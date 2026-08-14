<!-- START SERVICE DESIGN AREA -->
    <section id="services" class="services-area">
      <div class="container">
        <div class="grid grid-cols-12 gap-6">
          <div class="col-span-12">
            <div
              class="section-title section-black-title wow fadeInUp delay-0-2s"
            >
              <h2>Serviços</h2>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-12 gap-6">
@foreach ($listaServicos as $linha)
    @php
        // Alterna o layout em blocos de 4 itens: (8+4) na 1ª linha e (4+8) na 2ª linha
        $ehLargo = ($loop->index % 4 == 0) || ($loop->index % 4 == 3);
        $classeColuna = $ehLargo 
            ? 'col-span-12 md:col-span-7 lg:col-span-8' 
            : 'col-span-12 md:col-span-5 lg:col-span-4';
    @endphp

    <!-- START SINGLE SERVICE DESIGN AREA -->
    <div class="{{ $classeColuna }}">
        {{-- 'h-full flex flex-col justify-between' garante altura igual e conteúdo bem distribuído --}}
        <div class="service-item h-full flex flex-col justify-between wow fadeInUp delay-0-2s">
            <div>
                <i class="ri-arrow-right-up-line"></i>
                <h5>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</h5>
                <h4>{{ $linha->nome_servicos }}</h4>
                <p>{{ $linha->descricao_servicos }}</p>
            </div>
        </div>
    </div>
    <!-- / END SINGLE SERVICE DESIGN AREA -->
@endforeach
    </section>
    <!-- / END SERVICE DESIGN AREA -->