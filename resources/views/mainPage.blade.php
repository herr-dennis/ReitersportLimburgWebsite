
@extends("layouts.defaultLayout")
@section("title","Home")

@section("mainContent")

    <div id="page"  data-page="home" ></div>

    <div class="vue-mount" data-component="Brands"  ></div>
    <div class="banner">
        <div class="banner__content">
            <h2>{{ __("messages.welcome") }}</h2>
            <p>{{__("messages.welcomeUnderline") }}</p>
            <img src="{{asset("/images_general/title_front.png")}}" alt="logo">
        </div>
    </div>

    <div class="vue-mount" data-component="NewsFeed" data-endpoint="{{route("api.news")}}" ></div>
    <div style="
    background-color: #b91c1c;
    color: #ffffff;
    padding: 12px 20px;
    text-align: center;
    font-weight: 600;
    border-radius: 6px;
    margin-bottom: 20px;
">
        Deze website is momenteel nog in ontwikkeling.
    </div>

    <div class="container" >

        <h2>Aangepaste openingstijden tijdens de feestdagen</h2>

        <ul>
            <li>20 december: Gesloten</li>
            <li>21 december: Gesloten</li>
            <li>22 december: 09:00 - 18:00 uur</li>
            <li>23 december: 09:00 - 18:00 uur</li>
            <li>24 december: 09:00 - 16:00 uur</li>
            <li>25 december: Gesloten</li>
            <li>26 december: Gesloten</li>
            <li>27 december: Gesloten</li>
            <li>28 december: Gesloten</li>
            <li>29 december: 09:00 - 18:00 uur</li>
            <li>30 december: 09:00 - 18:00 uur</li>
            <li>31 december: Gesloten</li>
            <li>1 januari: Gesloten</li>
            <li>2 januari: 09:00 - 17:00 uur</li>
        </ul>

    </div>
    <div class="container">

        <h2>{{__("messages.welcomeTextH2")}}</h2>
        <p>{{ __("messages.welcomeText1") }}</p>
        <img src="{{asset("/images/defaultPic.jpg")}}"  >
        <p>{{ __("messages.welcomeText2") }}</p>
        <p>{{ __("messages.welcomeText3") }}</p>
        <p>{{ __("messages.welcomeText4") }}</p>

    </div>


    <div class="map-container">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2512.6531008233733!2d5.9761837!3d50.967117699999996!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c0bbc3c9db6993%3A0x82d0ca9c1369cd1!2sRuitersport%20Limburg!5e0!3m2!1sde!2sde!4v1776124083198!5m2!1sde!2sde"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>


@endsection
