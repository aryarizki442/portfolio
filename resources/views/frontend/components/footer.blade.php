<footer class="footer py-4 text-center">
    <div class="container">
        <p class="mt-1">&copy; {{ date('Y') }} Arya Rizqi. All Rights Reserved.</p>
    </div>
</footer>

<style>
    /* Footer utama */
    .footer {
        position: relative;
        background-image: url('{{ asset('images/bg-skills.png') }}');
        background-position: center top;
        background-repeat: no-repeat;
        background-size: cover;
        width: 100%;
        color: #aaa;
        text-align: center;
        padding: 40px 20px;
        overflow: hidden;
        margin-top: -25px;
        z-index: 15;

    }

    /* Footer text */
    .footer p {
        margin: 0;
        font-size: 16px;
        line-height: 1.5;
    }

    /* Responsive untuk tablet & HP */
    @media screen and (max-width: 1024px) {
        .footer {
            padding: 35px 15px;
            z-index: 15;
        }

        .footer p {
            font-size: 15px;
        }
    }

    @media screen and (max-width: 768px) {
        .footer {
            overflow: hidden;
            position: relative;
            background-image: url('{{ asset('images/bg-skills.png') }}');
            background-position: center top;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            width: 100%;
            z-index: 14;
            color: #aaa;
            z-index: 999;
            margin-top: -10px;
        }

        .footer p {
            font-size: 14px;
        }
    }

    @media screen and (max-width: 480px) {
        .footer {
            overflow: hidden;
            position: relative;
            background-image: url('{{ asset('images/bg-skills.png') }}');
            background-position: center top;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            width: 100%;
            z-index: 14;
            color: #aaa;
            z-index: 999;
            margin-top: -10px;
        }

        .footer p {
            font-size: 13px;
        }
    }

    @media screen and (max-width: 1280px) {
        .footer {
            overflow: hidden;
            position: relative;
            background-image: url('{{ asset('images/bg-skills.png') }}');
            background-position: center top;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            width: 100%;
            z-index: 14;
            color: #aaa;
            z-index: 999;
            margin-top: -10px;
        }
    }
</style>
