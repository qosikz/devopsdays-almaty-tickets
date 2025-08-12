@extends('admin.home') @section('content')
<!--
          <div class="row"><div class="col-sm-12"><div class="card-box"><div class="card-head"></div><form method="post" action="{{url('/visitors/main')}}"><div class="card-body row">
                            @if ($errors->any())
                                <div class="alert alert-danger"><strong>Whoops!</strong> There were some problems with your input.<br><br><ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul></div>
                            @endif
                            @csrf
                            <div class="col-lg-6 p-t-20"><div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width"><input class="mdl-textfield__input" type="text" id="txtLName"
                                           name="lastname" value="{{old('lastname')}}"><label class="mdl-textfield__label">Фамилия</label></div></div><div class="col-lg-6 p-t-20"><div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width"><input class="mdl-textfield__input" type="text" id="txtLName"
                                           name="firstname" value="{{old('firstname')}}"><label class="mdl-textfield__label">Имя</label></div></div><div class="col-lg-6 p-t-20"><div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width"><input class="mdl-textfield__input" type="text" id="txtLName"
                                           name="company" value="{{old('company')}}"><label class="mdl-textfield__label">Компания</label></div></div><div class="col-lg-6 p-t-20"><div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width"><input class="mdl-textfield__input" type="text" id="txtLName"
                                           name="position" value="{{old('position')}}"><label class="mdl-textfield__label">Должность</label></div></div><div class="col-lg-6 p-t-20"><div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width"><input id="phone" class="mdl-textfield__input" type="text"
                                           name="phone" value="{{old('phone')}}"><label class="mdl-textfield__label">Номер телефона</label></div></div><div class="col-lg-6 p-t-20"><div
                                    class="mdl-textfield mdl-js-textfield mdl-textfield--floating-label txt-full-width"><input class="mdl-textfield__input" type="text" name="email"
                                           data-inputmask="'alias': 'email'" value="{{old('email')}}"><label class="mdl-textfield__label">Email</label></div></div><div class="col-lg-12 p-t-20 text-center"><button type="submit"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 m-r-20 btn-pink">
                                    Submit
                                </button><button type="button"
                                        class="mdl-button mdl-js-button mdl-button--raised mdl-js-ripple-effect m-b-10 btn-default">
                                    Cancel
                                </button></div></div></form></div></div></div></div> -->
<style>
  .customer-type-container {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    gap: 10px;
    padding: 10px 0px;
  }

  .customer-type-container input[type="radio"] {
    display: none;
  }

  .customer-type-container label {
    padding: 10px 20px;
    border-radius: 15px;
    cursor: pointer;
    background-color: #f0f0f0;
    transition: background-color 0.3s, color 0.3s;
  }

  .customer-type-container input[type="radio"]:checked+label {
    background-color: #0c0c20;
    color: #fff;
  }

  .customer-type-container label:hover {
    background-color: #ddd;
  }

  .ticket {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: url('https://storage.yandexcloud.net/core247-website-static/DevOpsDays/ticket.svg') no-repeat;
    background-size: 100%;
    padding-left: 20px;
    border-radius: 10px;
    width: 600px;
    height: 200px;
    margin-top: 20px;
  }

  @media (max-width: 500px) {
    .ticket {
      background: url(https://storage.yandexcloud.net/core247-website-static/DevOpsDays/ticket_mob.svg) no-repeat;
      height: auto;
      flex-direction: column;
      width: 95%;
      padding-left: 0px;
      margin: auto;
      background-size: 100%;
    }

    .ticket-details {
      width: 90%;
      margin: 15px auto;
    }

    .ticket_box {
      flex-direction: column;
      width: 100%;
    }

    .ticket-image {
      /* flex-shrink: 0; */
      /* width: 20%; */
      height: 25%;
      text-align: center;
      margin: auto;
      padding-bottom: 20px;
      padding-top: 20px;
      width: 100%;
    }

    .ticket-image img {
      width: 95px;
      height: auto;
    }

    .ui-input {
      width: 100% !important;
      max-width: 100%;
    }
  }

  .ticket-details {
    display: flex;
    flex-direction: column;
  }

  .ticket-details div {
    margin-bottom: 10px;
  }

  .ticket-details div:last-child {
    margin-bottom: 0;
  }

  .ticket-details .title {
    font-size: 20px;
    font-weight: bold;
  }

  .ticket-details .info {
    font-size: 14px;
    color: #555;
  }

  .ticket-image {
    flex-shrink: 0;
    width: 20%;
  }

  .ticket-image img {
    border-radius: 50%;
    width: 95px;
    height: 95px;
  }

  .ticket_box {
    display: flex;
    width: 400px;
    justify-content: space-between;
  }

  .ticket_h {
    font-size: 14px;
    color: #0F0E1E;
    margin: 0px;
    font-weight: 600;
  }

  .ticket_left {
    width: 110px;
  }

  .ticket_right {
    width: 190px;
  }

  .gray {
    font-size: 14px;
    color: #889095;
    margin: 0px;
  }

  .black {
    font-size: 14px !important;
    color: #000 !important;
    margin: 0px !important;
    font-weight: 500 !important;
  }

  .title {
    font-size: 28px;
  }

  .conf-payment-form {
    max-width: 620px;
  }

  .conf-payment-form__item {
    min-width: 290px !important;
    width: 50%;
  }

  @media (min-width: 501px) {
    .ui-input {
      width: 290px !important;
    }
  }

  .ui-input {
    max-width: 350px !important;
    height: 50px !important;
  }

  .ui-btn {
    background-color: #0773F2 !important;
    color: #fff;
    font-weight: 500;
    width: 300px !important;
    max-width: 290px !important;
  }
</style>
<div class="container _1178"> @if ($limit < 400) <form id="regForm" action="">
    <!-- <div style="text-align:center;margin-top:40px;"><span class="step">1 Регистрация</span><span class="step"></span><span class="step"></span></div> -->
    <div class="conf-payment-progress" style="display:none;">
      <div class="conf-payment-progress__item active">
        <div class="conf-payment-progress__num">
          <span class="step">1</span>
        </div>
        <p class="conf-payment-progress__title">Registration</p>
      </div>
      <div class="conf-payment-progress__item">
        <div class="conf-payment-progress__num">
          <span class="step">2</span>
        </div>
        <p class="conf-payment-progress__title">DevOpsDay Almaty</p>
      </div>
    </div>
    <!-- One "tab" for each step in the form: -->
    <div class="tab">
      <div class="conf-payment-form">
        <h1 class="title">Buying a ticket to DevOpsDay '25 </h1>
        <div class="customer-type-container">
          <input class="customer-type" style="display:none" type="radio" id="physical" name="type" value="physical" checked>
          <label for="physical" style="display:none">Individual</label>
          <input class="customer-type" style="display:none" type="radio" id="legal" name="type" value="legal">
          <label for="legal" style="display:none">Legal</label>
          <input class="customer-type" type="radio" id="online" name="type" value="online" >
          <label for="online">Online</label>
        </div>
        <div class="ticket">
          <div class="ticket-details">
            <div class="ticket_h">DevOpsDays Almaty 2025</div>
            <div class="ticket_box">
              <div class="ticket-left">
                <p class="gray">Price:</p>
                <!-- <p class="black conf-payment-form__legend ticket-price">25 000 ₸</p> -->
                <!-- <p class="black conf-payment-form__legend ticket-price">Free</p> -->
                <p class="black conf-payment-form__legend ticket-price">15 000 ₸</p>
              </div>
              <div class="ticket-right">
                <p class="gray">Date and time:</p>
                <p class="black">24 October, 2025 (10:00-21:00)</p>
              </div>
            </div>
            <div class="info">
              <p class="gray">Location:</p>
              <p class="black"> Almaty, Farabi Hub </p>
            </div>
          </div>
          <div class="ticket-image">
            <img src="https://storage.yandexcloud.net/core247-website-static/DevOpsDays/event_img.png" alt="Event Image">
          </div>
        </div>
        <div class="conf-payment-form__row">
          <!--<div class="conf-payment-form__item"><p class="conf-payment-form__legend ticket-text">Стоимость билета</p><p class="conf-payment-form__legend ticket-price">10 000 〒</p></div>  -->
        </div>
        <div class="physical-form" >
          <div class="conf-payment-form__row">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend" oninput="this.className = ''">Name *</p>
              <input class="ui-input" id="firstname" name="firstname" />
              
            </div>
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Surname *</p>
              <input class="ui-input" id="lastname" name="lastname" />
              
            </div>
          </div>
          <div class="conf-payment-form__row">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">City *</p>
              <input class="ui-input" id="city" name="city" />
              
            </div>
          </div>
          <div class="conf-payment-form__row">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Phone *</p>
              <input id="phone" class="ui-input" placeholder="+" name="phone" />
              
            </div>
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">E-mail *</p>
              <input class="ui-input" id="email" type="email" name="email" />
              
            </div>
          </div>
          <div class="conf-payment-form__row">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Company *</p>
              <input class="ui-input" id="company" name="company" />
              
            </div>
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Position</p>
              <input class="ui-input" id="position" name="position" />
              
            </div>
          </div>
          <div class="conf-payment-form__row button">
            <div class="conf-payment-form__item conf-payment-form__submit">
              <button type="button" class="ui-btn ui-btn--blue" id="nextBtn" onclick="validateFirstTab()">Checkout</button>
              
            </div>
            <div class="conf-payment-form__item conf-payment-form__privacy">
              <label class="conf-payment-form__privacy-check">
                <span class="conf-payment-form__check-inp">
                  <input type="checkbox" checked />
                  <i class="fi-check-big"></i>
                </span>
                <span> I confirm my consent <span class="no-break">to the processing</span> of personal data <span class="no-break">in accordance</span>
                  <span class="no-break">with the terms of the </span>
                  <a class="ui-link" href="https://storage.yandexcloud.net/core247-website-static/DevOpsDays/PrivacyPolicy.pdf" target="_blank" >User Agreement </a>
                </span>
              </label>
              
            </div>
          </div>
        </div> 
        <div class="online-form" style="display:none">
          <div class="conf-payment-form__row">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend" oninput="this.className = ''">Firstname *</p>
              <input class="ui-input" id="online_firstname" name="online_firstname" />
              
            </div>
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Surname *</p>
              <input class="ui-input" id="online_lastname" name="online_lastname" />
              
            </div>
          </div>
          <!-- <div class="conf-payment-form__row" style="display: none;">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">City *</p>
              <input class="ui-input" id="online_city" name="online_city" value="online" />
              
            </div>
          </div> -->
          <div class="conf-payment-form__row">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Phone *</p>
              <input id="online_phone" class="ui-input" placeholder="+" name="online_phone" />
              
            </div>
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">E-mail *</p>
              <input class="ui-input" id="online_email" type="email" name="online_email" />
              
            </div>
          </div>
          <div class="conf-payment-form__row">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Company *</p>
              <input class="ui-input" id="online_company" name="online_company" />
              
            </div>
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Position</p>
              <input class="ui-input" id="online_position" name="online_position" />
              
            </div>
          </div>
          <div class="conf-payment-form__row button">
            <div class="conf-payment-form__item conf-payment-form__submit">
              <button type="button" class="ui-btn ui-btn--blue" id="nextBtn" onclick="validateFirstOnlineTab()">Register</button>
              
            </div>
            <div class="conf-payment-form__item conf-payment-form__privacy">
              <label class="conf-payment-form__privacy-check">
                <span class="conf-payment-form__check-inp">
                  <input type="checkbox" checked />
                  <i class="fi-check-big"></i>
                </span>
                <span> I confirm my consent <span class="no-break">to the processing</span> of personal data <span class="no-break">in accordance</span>
                  <span class="no-break">with the terms of the </span>
                  <a class="ui-link" href="https://storage.yandexcloud.net/core247-website-static/DevOpsDays/PrivacyPolicy.pdf" target="_blank" >User Agreement </a>
                </span>
              </label>
              
            </div>
          </div>
        </div>
        <div class="legal-form" style="display:none">
          <div class="conf-payment-form__row">
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend" oninput="this.className = ''">Company name *</p>
              <input class="ui-input" id="legal_company_name" name="legal_company_name" />
              
            </div>
            <div class="conf-payment-form__item">
              <p class="conf-payment-form__legend">Company legal address *</p>
              <input class="ui-input" id="legal_adress" name="legal_adress" />
              
            </div>
          </div>
          <div class="legal-form" style="display:none">
            <div class="conf-payment-form__row">
              <div class="conf-payment-form__item">
                <p class="conf-payment-form__legend">BIN *</p>
                <input class="ui-input" id="legal_bin" name="legal_bin" />
                
              </div>
              <div class="conf-payment-form__item">
                <p class="conf-payment-form__legend">IIK *</p>
                <input class="ui-input" id="legal_iik" name="legal_iik" />
                
              </div>
            </div>
            <div class="conf-payment-form__row">
              <div class="conf-payment-form__item">
                <p class="conf-payment-form__legend">Bank </p>
                <input class="ui-input" id="legal_bank" name="legal_bank" />
                
              </div>
              <div class="conf-payment-form__item">
                <p class="conf-payment-form__legend">BIK </p>
                <input class="ui-input" id="legal_bik" name="legal_bik" />
                
              </div>
            </div>
            <div class="conf-payment-form__row">
              <div class="conf-payment-form__item">
                <p class="conf-payment-form__legend">Tickets count *</p>
                <input class="ui-input" id="legal_ticket_count" name="legal_ticket_count" />
                
              </div>
              <div class="conf-payment-form__item">
                <p class="conf-payment-form__legend">E-mail *</p>
                <input class="ui-input" id="legal_email" type="email" name="legal_email" />
                
              </div>
            </div>
            <div class="conf-payment-form__row">
              <div class="conf-payment-form__item">
                <p class="conf-payment-form__legend">Телефон *</p>
                <input id="legal_phone" class="ui-input" placeholder="+" name="legal_phone" />
                
              </div>
            </div>
            <div class="conf-payment-form__row button">
              <div class="conf-payment-form__item conf-payment-form__submit">
                <button type="button" class="ui-btn ui-btn--blue" id="nextBtn" onclick="validateFirstLegalTab()">Checkout</button>
                
              </div>
              <div class="conf-payment-form__item conf-payment-form__privacy">
                <label class="conf-payment-form__privacy-check">
                  <span class="conf-payment-form__check-inp">
                    <input type="checkbox" checked />
                    <i class="fi-check-big"></i>
                  </span>
                  <span> I confirm my consent <span class="no-break">to the processing</span> of personal data <span class="no-break">in accordance</span>
                    <span class="no-break">with the terms of the </span>
                    <a class="ui-link" href="https://storage.yandexcloud.net/core247-website-static/DevOpsDays/PrivacyPolicy.pdf" target="_blank" >User Agreement </a>
                  </span>
                </label>
                
              </div>
            </div>
          </div>
        </div> 
      </div>
    </div>
    <!-- Юр лица <div class="tab last_page"><h1>Спасибо за заявку!</h1><img src="https://storage.yandexcloud.net/core247-website-static/DevOpsDays/circle.png" alt="Logo" class="logo_aty"><p>Мы передали вашу анкету нашему менеджеру.</p><p>Скоро он отправит счет для оплаты на почту, которую вы указали в заявке — и вы сможете оплатить билеты. </p><p>Подписывайтесь на  <a href="https://t.me/+TW6vZvuA1mg0MzUy">Telegram-канал</a> DevOpsDays Almaty, чтобы быть в курсе новостей. </p><p>И до встречи🫡</p><button type="button" class="ui-btn ui-btn--blue full" id="nextBtn" onclick="location.href='https://devopsdays.kz/'">На страницу мероприятия!</button></div>  -->
    <div class="tab last_page">
      <div class="thanks_physic">
        <img src="https://storage.yandexcloud.net/core247-website-static/DevOpsDays/circle.png" alt="Logo" class="logo_aty">
        <h1>Thank you for your purchase!</h1>
        <p>We sent the ticket to the email you specified in the form.</p>
        <p>Save it to your phone or print it.</p>
        <p>Follow the news of DevOpsDays Almaty 2025 in <a href="https://t.me/+TW6vZvuA1mg0MzUy">Telegram-channel</a> — there we will talk about speakers, introduce partners and keep you informed of the most important things. </p>
        <p>And see you later 🫡</p>
        <!-- <button type="button" class="ui-btn ui-btn--blue full" id="nextBtn" onclick="location.href='https://devopsdays.kz/'">To the event page!</button>-->
        <a  class="ui-btn ui-btn--blue full" id="nextBtn" href="https://devopsdays.kz/" target="_parent">To the event page!</a>

      </div>
      <div class="thanks_legal" style="display:none">
        <h1>Thanks for your request! </h1>
        <img src="https://storage.yandexcloud.net/core247-website-static/DevOpsDays/circle.png" alt="Logo" class="logo_aty">
        <p>We have forwarded your request to our manager.</p>
        <p>Soon he will send an invoice for payment to the email address you specified in the application - and you will be able to pay for the tickets. </p>
        <p>Subscribe to <a href="https://t.me/+TW6vZvuA1mg0MzUy">Telegram-channel</a> DevOpsDays Almaty, to keep up to date with news. </p>
        <p>And see you later🫡</p>
        <!-- <button type="button" class="ui-btn ui-btn--blue full" id="nextBtn" onclick="location.href='https://devopsdays.kz/'">To the event page!</button> -->
        <a  class="ui-btn ui-btn--blue full" id="nextBtn" href="https://devopsdays.kz/" target="_parent">To the event page!</a>

      </div>
      <div class="thanks_online" style="display:none">
        <h1>Thanks for your request!</h1>
        <img src="https://storage.yandexcloud.net/core247-website-static/DevOpsDays/circle.png" alt="Logo" class="logo_aty">
        <p>We have registered you as a participant in the online broadcast.</p>
        <p>We'll send you a link to the stream <b>4 october via email</b></p>
        <p>Subscribe to<a href="https://t.me/+TW6vZvuA1mg0MzUy">Telegram-channel </a> DevOpsDays Almaty, to keep up to date with news.</p>
        <p>And see you later🫡</p>
        <!-- <button type="button" class="ui-btn ui-btn--blue full" id="nextBtn" onclick="location.href='https://devopsdays.kz/'">To the event page!</button> -->
        <a  class="ui-btn ui-btn--blue full" id="nextBtn" href="https://devopsdays.kz/" target="_parent">To the event page!</a>

      </div>
    </div>
    <!-- <div style="overflow:auto;"><div style="float:right;"><button type="button" id="prevBtn" onclick="nextPrev(-1)">Previous</button><button type="button" id="nextBtn" onclick="nextPrev(1)">Перейти к оплате</button></div></div> -->
    <!-- Circles which indicates the steps of the form: -->
    </form> @else <div class="tab last_page_closed">
      <p>Registration is closed 😱 but you can participate in <a href="https://devopsdays.kz/#apply">online stream</a>. </p>
      <img src="assets/img/logo_aty.jpg" alt="Logo" class="logo_aty">
    </div> @endif </div>
    <script>
    (function (p, a, y, b, o, x) {
        o = p.createElement(a);
        x = p.getElementsByTagName(a)[0];
        o.async=1;
        o.src = 'https://cdn.freedompay.kz/widget/checkout.js?' + 1 * new Date();
        x.parentNode.insertBefore(o, x);
    })(document, 'script');
  </script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
<script type="text/javascript" src="{{ URL::to('/') }}/assets/js/form.js" />
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.1.min.js"></script>
<script type="text/javascript" src="{{ URL::to('/') }}/assets/js/jquery.maskedinput.min.js"></script>
<script>
  //Код jQuery, установливающий маску для ввода телефона элементу input
  //1. После загрузки страницы,  когда все элементы будут доступны выполнить...
  $(function() {
    //2. Получить элемент, к которому необходимо добавить маску
    $("#phone").mask("+7(799) 999-9999");
    $("#legal_phone").mask("+7(799) 999-9999");
  });
</script> @stop