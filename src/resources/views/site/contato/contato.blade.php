<!-- START SINGLE PAGE DESIGN AREA -->
    <section class="single-page-hero-area">
      <div class="container">
        <div class="grid grid-cols-12 items-center gap-6">
          <div class="col-span-12">
            <h2>Contato</h2>
            <p>
              Preencha o formulário abaixo para entrar em contato conosco. Estamos sempre
              abertos a novas oportunidades e farei o meu melhor para
              responder à sua mensagem dentro de 24 horas.
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- // END SINGLE PAGE DESIGN AREA -->
    <!-- START CONTACT DESIGN AREA -->
    <section id="contact" class="contact-area">
      <div class="container">
        <div class="grid grid-cols-12 gap-6">
          <div class="col-span-12 xl:col-span-12">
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
              <!-- <div class="single-contact wow fadeInUp" data-wow-delay=".2s"> 
                <span class="circle-btn">
                  <i class="ri-map-pin-line"></i>
                </span>
                <h2>Nosso escritório:</h2>
                <p>Jurain,Dhaka Bangladesh</p>
              </div> -->
              <!-- / END CONTACT SINGLEDESIGN AREA -->
              <!-- START CONTACT SINGLEDESIGN AREA -->
              <div class="single-contact wow fadeInUp" data-wow-delay=".4s">
                <span class="circle-btn">
                  <i class="ri-headphone-line"></i>
                </span>
                <h2>Telefone:</h2>
                <p>+5511941566402</p>
              </div>
              <!-- / END CONTACT SINGLEDESIGN AREA -->
              <!-- START CONTACT SINGLEDESIGN AREA -->
              <div class="single-contact wow fadeInUp" data-wow-delay=".6s">
                <span class="circle-btn">
                  <i class="ri-mail-line"></i>
                </span>
                <h2>Email:</h2>
                <p>oliveira.vanessa22@yahoo.com</p>
              </div>
              <!-- / END CONTACT SINGLEDESIGN AREA -->
              <!-- START CONTACT SINGLEDESIGN AREA -->
              <div class="single-contact wow fadeInUp" data-wow-delay=".6s">
                <h2>Rede sociais:
                </h2>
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
              <form
                id="contactForm"
                class="contact-form"
                action="{{ route('contact.store') }}"
                method="post"
              >
                @csrf
                <div class="grid grid-cols-12 gap-6">
                  <div class="col-span-12 md:col-span-6">
                    <div class="form-group">
                      <label for="name">Nome completo</label>
                      <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control"
                        value=""
                        placeholder="Steve Milner"
                        required=""
                        data-error="Por favor, insira seu nome"
                      />
                      <label for="name" class="for-icon"
                        ><i class="far fa-user"></i
                      ></label>
                      <div class="help-block with-errors"></div>
                    </div>
                  </div>
                  <div class="col-span-12 md:col-span-6">
                    <div class="form-group">
                      <label for="email">Email</label>
                      <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value=""
                        placeholder="hello@websitename.com"
                        required=""
                        data-error="Insira um email válido"
                      />
                      <label for="email" class="for-icon"
                        ><i class="far fa-envelope"></i
                      ></label>
                      <div class="help-block with-errors"></div>
                    </div>
                  </div>
                  <div class="col-span-12">
                    <div class="form-group">
                      <label for="name">Assunto</label>
                      <input
                        type="text"
                        id="subject"
                        name="subject"
                        class="form-control"
                        value=""
                        placeholder="Seu Assunto"
                        required=""
                        data-error="Insira o assunto da mensagem"
                      />
                      <label for="name" class="for-icon"
                        ><i class="far fa-user"></i
                      ></label>
                      <div class="help-block with-errors"></div>
                    </div>
                  </div>
                  <div class="col-span-12">
                    <div class="form-group">
                      <label for="message">Sua Mensagem</label>
                      <textarea
                        name="message"
                        id="message"
                        class="form-control"
                        rows="4"
                        placeholder="Escreva sua mensagem"
                        required=""
                        data-error="Por favor, escreva sua mensagem"
                      ></textarea>
                      <div class="help-block with-errors"></div>
                    </div>
                  </div>
                  <div class="col-span-12">
                    <div class="form-group mb-0">
                      <button type="submit" class="theme-btn">
                        Enviar <i class="ri-mail-line"></i>
                      </button>
                      <div id="msgSubmit" class="hidden"></div>
                    </div>
                  </div>
                  <div class="col-span-12 text-center">
                    <p class="input-success">
                      Nossa equipe entrará em contato com você em breve. Obrigado por sua mensagem!
                    </p>
                    <p class="input-error">
                      Desculpe, não foi possível enviar a mensagem. Por favor, tente novamente.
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