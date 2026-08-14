<!-- START CONTACT DESIGN AREA -->
    <section id="contact" class="contact-area">
      <div class="container">
        <div class="grid grid-cols-12 gap-6">
          <div class="col-span-12">
            <div
              class="section-title section-black-title wow fadeInUp delay-0-2s"
            >
              <h2>Soluções jurídicas pra você</h2>
            </div>
          </div>
        </div>
        <div class="grid grid-cols-12 gap-6">
          <div class="col-span-12 lg:col-span-4">
            <div class="contact-content-part wow fadeInUp delay-0-2s">
              <!-- START CONTACT SINGLEDESIGN AREA -->
              <div class="single-contact wow fadeInUp" data-wow-delay=".2s">
                <span class="circle-btn">
                  <i class="ri-map-pin-line"></i>
                </span>
                <h2>Nosso escritório:</h2>
                <p>Jurain,Dhaka Bangladesh</p>
              </div>
              <!-- / END CONTACT SINGLEDESIGN AREA -->
              <!-- START CONTACT SINGLEDESIGN AREA -->
              <div class="single-contact wow fadeInUp" data-wow-delay=".4s">
                <span class="circle-btn">
                  <i class="ri-headphone-line"></i>
                </span>
                <h2>Telefone:</h2>
                <p>+1234321321</p>
              </div>
              <!-- / END CONTACT SINGLEDESIGN AREA -->
              <!-- START CONTACT SINGLEDESIGN AREA -->
              <div class="single-contact wow fadeInUp" data-wow-delay=".6s">
                <span class="circle-btn">
                  <i class="ri-mail-line"></i>
                </span>
                <h2>Email:</h2>
                <p>oliveira.vanessa22@yahoo.com.br</p>
              </div>
              <!-- / END CONTACT SINGLEDESIGN AREA -->
              <!-- START CONTACT SINGLEDESIGN AREA -->
              <div class="single-contact wow fadeInUp" data-wow-delay=".6s">
                <h2>Redes Sociais:</h2>
                <div class="about-social">
                  <ul>
                    <li>
                      <a href="https://wa.me/55SEUNUMERO" target="_blank" rel="noopener noreferrer" aria-label="Falar pelo WhatsApp">
                        <i class="ri-whatsapp-line"></i>
                      </a>
                    </li>
                    <li>
                      <a href="https://instagram.com/vanesolmms" target="_blank" rel="noopener noreferrer" aria-label="Visitar Instagram">
                        <i class="ri-instagram-line"></i>
                      </a>
                    </li>
                    <!-- <li> 
                      <a href=""><i class="ri-github-line"></i></a>
                    </li> -->
                  </ul>
                </div>
              </div>
              <!-- / END CONTACT SINGLEDESIGN AREA -->
            </div>
          </div>
          <!-- START CONTACT FORM DESIGN AREA -->
          <div class="col-span-12 lg:col-span-8">
            <div class="contact-form contact-form-area wow fadeInUp delay-0-4s">
              @if (session('success'))
                <p class="input-success">{{ session('success') }}</p>
              @endif

              <form id="contactForm" class="contact-form" action="{{ route('contact.store') }}" method="post">
                @csrf
                <div class="grid grid-cols-12 !gap-6">
                  <div class="col-span-12 md:col-span-6">
                    <div class="form-group relative">
                      <label for="name">Nome</label>
                      <input
                        type="text"
                        id="name"
                        class="form-control"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Seu nome"
                        required
                        data-error="Por favor, insira seu nome"
                      />
                      <label for="name" class="for-icon"
                        ><i class="far fa-user"></i
                      ></label>
                      @error('name')<div class="help-block with-errors">{{ $message }}</div>@enderror
                    </div>
                  </div>
                  <div class="col-span-12 md:col-span-6">
                    <div class="form-group">
                      <label for="email">Email</label>
                      <input
                        type="email"
                        id="email"
                        class="form-control"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="seu@email.com"
                        required
                        data-error="Por favor insira um Email válido"
                      />
                      <label for="email" class="for-icon"
                        ><i class="far fa-envelope"></i
                      ></label>
                      @error('email')<div class="help-block with-errors">{{ $message }}</div>@enderror
                    </div>
                  </div>
                  <div class="col-span-12 md:col-span-12">
                    <div class="form-group">
                      <label for="subject">Assunto</label>
                      <input
                        type="text"
                        id="subject"
                        class="form-control"
                        name="subject"
                        value="{{ old('subject') }}"
                        placeholder="Seu Assunto"
                        required
                        data-error="Por favor, insira o assunto da mensagem"
                      />
                      <label for="subject" class="for-icon"
                        ><i class="far fa-user"></i
                      ></label>
                      @error('subject')<div class="help-block with-errors">{{ $message }}</div>@enderror
                    </div>
                  </div>
                  <div class="col-span-12 md:col-span-12">
                    <div class="form-group">
                      <label for="message">Sua mensagem</label>
                      <textarea
                        name="message"
                        id="message"
                        class="form-control"
                        rows="4"
                        placeholder="Escreva sua mensagem"
                        required
                        data-error="Por favor, escreva sua mensagem"
                      >{{ old('message') }}</textarea>
                      @error('message')<div class="help-block with-errors">{{ $message }}</div>@enderror
                    </div>
                  </div>
                  <div class="col-span-12 md:col-span-12">
                    <div class="form-group mb-0">
                      <button type="submit" class="theme-btn">
                        Enviar <i class="ri-mail-line"></i>
                      </button>
                      <div id="msgSubmit" class="hidden"></div>
                    </div>
                  </div>
                  <div class="col-span-12 text-center md:col-span-12">
                    <p class="input-success">
                      Nós recebemos seu email e entraremos em contato com você em breve. Obrigado por entrar em contato!
                    </p>
                    <p class="input-error">
                      Desculpe, houve um erro ao enviar sua mensagem. Por favor, tente novamente mais tarde ou entre em contato conosco diretamente pelo email:
                    </p>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <!-- / END CONTACT FORM DESIGN AREA -->
        </div>
      </div>
    </section>
<!-- / END CONTACT DESIGN AREA -->
