<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    config(['scout.driver' => 'collection']);
});

function crearPizza(array $overrides = []): Product
{
    return Product::create(array_merge([
        'name' => 'Pepperoni',
        'slug' => 'pepperoni',
        'category' => 'pizzas',
        'price_chica' => 100,
        'price_mediana' => 150,
        'price_grande' => 200,
        'active' => true,
    ], $overrides));
}

function carritoCon(Product $product, string $size = 'grande', int $qty = 2): array
{
    return ['cart' => [$product->id.'-'.$size => ['product_id' => $product->id, 'size' => $size, 'qty' => $qty]]];
}

function crearAdmin(): User
{
    $admin = User::factory()->create();
    $admin->is_admin = true;
    $admin->save();

    return $admin;
}

function datosPedido(array $overrides = []): array
{
    return array_merge([
        'customer_name' => 'Ana Prueba',
        'phone' => '492 123 4567',
        'delivery_type' => 'domicilio',
        'address' => 'Calle 1 #23',
        'payment_method' => 'efectivo',
    ], $overrides);
}

it('muestra la portada y el menu', function () {
    crearPizza();

    $this->get('/')->assertOk()->assertSee("Yeyo's Pizza");
    $this->get('/menu')->assertOk()->assertSee('Pepperoni');
});

it('busca productos en el menu', function () {
    crearPizza();
    crearPizza(['name' => 'Hawaiana', 'slug' => 'hawaiana']);

    $this->get('/menu?q=pepper')->assertOk()->assertSee('Pepperoni')->assertDontSee('Hawaiana');
});

it('agrega productos al carrito', function () {
    $pizza = crearPizza();

    $this->post(route('cart.store', $pizza), ['size' => 'grande', 'quantity' => 2])
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('cart');
});

it('exige elegir tamano en las pizzas', function () {
    $pizza = crearPizza();

    $this->post(route('cart.store', $pizza), ['quantity' => 1])->assertSessionHasErrors('size');
});

it('muestra el total del carrito con el precio de la base de datos', function () {
    $pizza = crearPizza();

    $this->withSession(carritoCon($pizza))->get('/carrito')->assertOk()->assertSee('400.00');
});

it('crea un pedido en efectivo a domicilio', function () {
    config(['yeyos.delivery_fee' => 30]);
    $pizza = crearPizza();

    $this->withSession(carritoCon($pizza))
        ->post(route('checkout.store'), datosPedido())
        ->assertRedirect();

    $order = Order::with('items')->firstOrFail();

    expect((float) $order->total)->toBe(430.0)
        ->and((float) $order->delivery_fee)->toBe(30.0)
        ->and($order->items)->toHaveCount(1)
        ->and($order->status)->toBe('nuevo')
        ->and($order->payment_status)->toBe('pendiente');
});

it('no cobra envio si el pedido es para recoger', function () {
    $pizza = crearPizza();

    $this->withSession(carritoCon($pizza))
        ->post(route('checkout.store'), datosPedido(['delivery_type' => 'recoger', 'address' => null]))
        ->assertRedirect();

    expect((float) Order::firstOrFail()->total)->toBe(400.0);
});

it('pide direccion cuando es a domicilio', function () {
    $pizza = crearPizza();

    $this->withSession(carritoCon($pizza))
        ->post(route('checkout.store'), datosPedido(['address' => '']))
        ->assertSessionHasErrors('address');

    expect(Order::count())->toBe(0);
});

it('no permite pagar con tarjeta si Stripe no esta configurado', function () {
    $pizza = crearPizza();

    $this->withSession(carritoCon($pizza))
        ->post(route('checkout.store'), datosPedido(['payment_method' => 'tarjeta']))
        ->assertSessionHasErrors('payment_method');
});

it('redirige a Stripe cuando se paga con tarjeta', function () {
    config(['yeyos.stripe_secret' => 'sk_test_123']);
    Http::fake([
        'api.stripe.com/*' => Http::response(['id' => 'cs_test_1', 'url' => 'https://checkout.stripe.com/c/pay/cs_test_1']),
    ]);
    $pizza = crearPizza();

    $this->withSession(carritoCon($pizza))
        ->post(route('checkout.store'), datosPedido(['payment_method' => 'tarjeta']))
        ->assertRedirect('https://checkout.stripe.com/c/pay/cs_test_1');

    expect(Order::firstOrFail()->stripe_session_id)->toBe('cs_test_1');
});

it('marca el pedido como pagado cuando Stripe confirma el pago', function () {
    config(['yeyos.stripe_secret' => 'sk_test_123']);
    $pizza = crearPizza();

    $order = Order::create([
        'code' => 'ABCD1234', 'customer_name' => 'Ana', 'phone' => '4921234567',
        'delivery_type' => 'recoger', 'payment_method' => 'tarjeta',
        'subtotal' => 100, 'delivery_fee' => 0, 'total' => 100,
    ]);

    Http::fake([
        'api.stripe.com/*' => Http::response([
            'payment_status' => 'paid',
            'client_reference_id' => 'ABCD1234',
            'amount_total' => 10000,
        ]),
    ]);

    $this->get(route('checkout.return', ['order' => $order, 'session_id' => 'cs_test_1']))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->payment_status)->toBe('pagado');
});

it('no marca como pagado si el monto no coincide', function () {
    config(['yeyos.stripe_secret' => 'sk_test_123']);

    $order = Order::create([
        'code' => 'ABCD1234', 'customer_name' => 'Ana', 'phone' => '4921234567',
        'delivery_type' => 'recoger', 'payment_method' => 'tarjeta',
        'subtotal' => 100, 'delivery_fee' => 0, 'total' => 100,
    ]);

    Http::fake([
        'api.stripe.com/*' => Http::response([
            'payment_status' => 'paid',
            'client_reference_id' => 'ABCD1234',
            'amount_total' => 500,
        ]),
    ]);

    $this->get(route('checkout.return', ['order' => $order, 'session_id' => 'cs_test_1']));

    expect($order->fresh()->payment_status)->toBe('pendiente');
});

it('muestra el seguimiento del pedido por su codigo', function () {
    $order = Order::create([
        'code' => 'ZXCV9876', 'customer_name' => 'Ana', 'phone' => '4921234567',
        'delivery_type' => 'recoger', 'payment_method' => 'efectivo',
        'subtotal' => 100, 'delivery_fee' => 0, 'total' => 100,
    ]);

    $this->get(route('orders.show', $order))->assertOk()->assertSee('ZXCV9876');
});

it('protege el panel de administracion', function () {
    $this->get('/admin')->assertRedirect('/login');

    $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();

    $this->actingAs(crearAdmin())->get('/admin')->assertOk();
});

it('permite al administrador actualizar un pedido', function () {
    $order = Order::create([
        'code' => 'ZXCV9876', 'customer_name' => 'Ana', 'phone' => '4921234567',
        'delivery_type' => 'recoger', 'payment_method' => 'efectivo',
        'subtotal' => 100, 'delivery_fee' => 0, 'total' => 100,
    ]);

    $this->actingAs(crearAdmin())
        ->patch(route('admin.orders.update', $order->id), ['status' => 'preparando', 'payment_status' => 'pagado'])
        ->assertRedirect();

    $order->refresh();
    expect($order->status)->toBe('preparando')
        ->and($order->payment_status)->toBe('pagado')
        ->and($order->paid_at)->not->toBeNull();
});

it('permite al administrador crear un producto', function () {
    $this->actingAs(crearAdmin())
        ->post(route('admin.products.store'), [
            'name' => 'Pizza de la casa',
            'category' => 'pizzas',
            'price_mediana' => 150,
            'active' => 1,
        ])
        ->assertRedirect(route('admin.products.index'));

    expect(Product::where('slug', 'pizza-de-la-casa')->exists())->toBeTrue();
});

it('exige al menos un precio al crear un producto', function () {
    $this->actingAs(crearAdmin())
        ->post(route('admin.products.store'), ['name' => 'Sin precio', 'category' => 'pizzas'])
        ->assertSessionHasErrors('price');
});
