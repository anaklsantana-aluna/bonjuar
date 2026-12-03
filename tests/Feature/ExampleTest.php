<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Nosso cardápio');
        $response->assertSeeInOrder([
            'Uma experiência em cada sabor',
            'Nosso cardápio',
            'Uma experiência em cada sabor',
        ]);
        $response->assertSee('O que você não quer no pedido?');
        $response->assertSee('Avalie sua experiência');
        $response->assertSee('Comentário sobre seu pedido');
        $response->assertSee('Entrar e ver cardápio');
        $response->assertSee('Acesso demonstrativo: não verificamos nem guardamos sua senha.');
        $response->assertSee('Pratos principais');

        $response->assertSee('Costela ao Molho');
        $response->assertSee('Salmão Grelhado');
        $response->assertDontSee('id="tab-comidas"');
        $response->assertDontSee('tablist');
        $response->assertSee('Bebidas');
        $response->assertSee('Coquetel Cítrico');
        $response->assertSee('Refresco de Morango');
        $response->assertSee('Bolos');
        $response->assertSee('Bolo de Festa');
        $response->assertSee('Panna Cotta de Morango');
        $response->assertSee('Pães');
        $response->assertSee('Pão Integral');
        $response->assertSee('Pão de Forma');
        $response->assertSeeInOrder([
            'Pratos principais',
            'Prato da Casa',
            'Bebidas',
            'Coquetel Cítrico',
            'Bolos',
            'Bolo de Festa',
            'Pães',
            'Pão Integral',
        ]);
        $response->assertSee('Adicionar ao carrinho');
        $response->assertSee('order-layout');
        $response->assertSee('Seu carrinho');
        $response->assertSee('Área administrativa');
        $response->assertSee('admin123');
        $response->assertSee('Gráfico de lucro diário');
        $response->assertSee('Situação dos pedidos');
        $response->assertSee('Pedidos recentes');
        $response->assertSee('Mais vendidos');
        $response->assertSee('Atenção ao estoque');
        $response->assertSee('Experiência dos clientes');
        $response->assertSee('images/restaurante.jpg');
        $response->assertSee('Entrega e pagamento');
        $response->assertSee('Entrega por motoboy');
        $response->assertSee('Retirada no local');
        $response->assertSee('Pix');
        $response->assertSee('QR Code ilustrativo, não pagável');
        $response->assertSee('Cartão');
        $response->assertSee('Dinheiro');
        $response->assertSee('Endereço para entrega');
        $response->assertSee('localStorage');
        $response->assertSee('salvo somente neste navegador');
        $response->assertSee('saved-orders-list');
    }
}
