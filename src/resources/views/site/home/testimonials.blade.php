<section class="testimonials-area">
    <div class="container">
        <div class="grid grid-cols-12">
            <div class="col-span-12">
                <div class="section-title section-black-title wow fadeInUp delay-0-2s">
                    <h2>Depoimentos</h2>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            @foreach ($listaDepo as $linha)
                @php
                    $cliente = $linha->DepoimentoCliente;
                @endphp

                <!-- START SINGLE TESTIMONIALS DESIGN AREA -->
                <div class="col-span-12 md:col-span-6 lg:col-span-4">
                    <div class="testimonial-item h-full flex flex-col justify-between wow fadeInUp delay-0-2s">
                        <div>
                            <div class="author">
                                <img src="{{ asset('oliveiralapa/images/' . ($cliente->foto_cliente ?? 'testimonials/author1.jpg')) }}" alt="Cliente" />
                            </div>
                            <div class="text">
                                {{ $linha->conteudo_depoimento }}
                            </div>
                        </div>
                        <div class="testi-des">
                            <h5>{{ $cliente->nome_cliente ?? 'Cliente' }}</h5>
                            <span>Direito Previdenciário</span>
                        </div>
                    </div>
                </div>
                <!-- / END SINGLE TESTIMONIALS DESIGN AREA -->
            @endforeach
        </div>
    </div>
</section>