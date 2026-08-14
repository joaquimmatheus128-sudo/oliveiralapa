    <div class="projects-area" id="portfolio" style="background-color: #1A1A1A !important; background: #1A1A1A !important;">

      <div class="container-fluid">
        <div class="projects-area" id="portfolio" style="background-color: #1A1A1A !important; background: #1A1A1A !important;">
    <div class="container-fluid">
        
        <!-- ADICIONE ESTA LINHA AQUI (antes do foreach) -->
        <div class="portfolio-grid grid grid-cols-12 gap-6">

            @foreach ($listaGaleria as $linha)
                @php
                    $gridClass = $loop->index < 2 
                        ? 'col-span-12 md:col-span-6' 
                        : 'col-span-12 md:col-span-6 xl:col-span-4';
                @endphp

                <!-- START SINGLE PORTFOLIO DESIGN AREA -->
                <div class="portfolio-item category-1 {{ $gridClass }}">
                    <a href="{{ asset('oliveiralapa/images/' . $linha->arquivo_galeria) }}" class="work-popup">
                        <div class="portfolio-box">
                            <!-- Image -->
                            <img 
                                src="{{ asset('oliveiralapa/images/' . $linha->arquivo_galeria) }}" 
                                alt="{{ $linha->nome_galeria }}" 
                                data-rjs="2"
                            />
                            
                            <!-- Category -->
                            <span class="portfolio-category">{{ $linha->titulo_galeria }}</span>
                            
                            <!-- Caption -->
                            <div class="portfolio-caption">
                                <h1>{{ $linha->frase_galeria }}</h1>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- END SINGLE PORTFOLIO DESIGN AREA -->
            @endforeach

        <!-- FECHE A DIV AQUI (depois do endforeach) -->
        </div>

    </div>
</div>
        </div>
      </div>
    </div>
    