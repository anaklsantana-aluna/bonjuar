<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#6d28d9">
    <title>Bonjuar | Um sabor especial espera por você</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #241a35;
            background: #f8f6fb;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            --purple: #6d28d9;
            --purple-dark: #4c1d95;
            --purple-light: #f1eafe;
            --gold: #f3c969;
            --muted: #716b7d;
        }

        * {
            box-sizing: border-box;
        }

        [hidden] {
            display: none !important;
        }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(ellipse at 4% 8%, rgba(218, 198, 255, .35), transparent 28%),
                radial-gradient(ellipse at 94% 48%, rgba(245, 220, 167, .2), transparent 24%),
                #f8f6fb;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .site-header {
            position: sticky;
            z-index: 20;
            top: 0;
            width: min(1120px, calc(100% - 48px));
            height: 88px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(248, 246, 251, .92);
            backdrop-filter: blur(16px);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: var(--purple-dark);
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -.06em;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 13px 13px 13px 5px;
            background: linear-gradient(145deg, #8b5cf6, var(--purple-dark));
            color: #fff;
            font-size: 1.25rem;
            letter-spacing: 0;
            box-shadow: 0 7px 16px rgba(109, 40, 217, .22);
        }

        .header-link {
            color: var(--purple-dark);
            font-size: .92rem;
            font-weight: 700;
        }

        .header-link:hover,
        .text-link:hover {
            text-decoration: underline;
        }

        .page-content {
            width: min(1120px, calc(100% - 48px));
            min-height: calc(100vh - 88px);
            margin: 0 auto;
            padding: 46px 0 76px;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: clamp(42px, 8vw, 112px);
        }

        .intro {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 570px;
            padding: clamp(34px, 5vw, 58px);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: 30px;
            background:
                linear-gradient(115deg, rgba(28, 16, 43, .88) 0%, rgba(47, 24, 68, .68) 58%, rgba(81, 46, 105, .38) 100%),
                url("/images/restaurante.jpg") center / cover no-repeat;
            box-shadow: 0 30px 75px rgba(38, 21, 58, .24);
        }

        .intro::after {
            position: absolute;
            right: -85px;
            bottom: -135px;
            width: 290px;
            height: 290px;
            border: 1px solid rgba(243, 201, 105, .38);
            border-radius: 50%;
            box-shadow: 0 0 0 28px rgba(243, 201, 105, .06), 0 0 0 56px rgba(243, 201, 105, .04);
            content: "";
            pointer-events: none;
        }

        .intro > * {
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border: 1px solid rgba(243, 201, 105, .52);
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            color: #fff3d4;
            font-size: .8rem;
            font-weight: 700;
            backdrop-filter: blur(10px);
        }

        .eyebrow-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--gold);
            box-shadow: 0 0 12px rgba(243, 201, 105, .75);
        }

        h1 {
            max-width: 580px;
            margin: 28px 0 19px;
            color: #211634;
            font-size: clamp(2.85rem, 5.2vw, 5rem);
            line-height: 1.01;
            letter-spacing: -.07em;
        }

        .intro h1 {
            color: #fff;
        }

        h1 span {
            color: var(--purple);
        }

        .intro h1 span {
            display: block;
            color: #f3d996;
        }

        .intro-copy {
            max-width: 460px;
            margin: 0;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.75;
        }

        .intro .intro-copy,
        .intro .benefits li {
            color: rgba(255, 255, 255, .9);
        }

        .intro-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 30px;
        }

        .intro-cta {
            display: inline-flex;
            min-height: 50px;
            align-items: center;
            justify-content: center;
            padding: 0 22px;
            border: 1px solid rgba(255, 255, 255, .4);
            border-radius: 12px;
            background: linear-gradient(135deg, #f3d996, #f0c35c);
            box-shadow: 0 10px 24px rgba(13, 9, 20, .2);
            color: #38244f;
            font-size: .92rem;
            font-weight: 800;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .intro-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(13, 9, 20, .28);
        }

        .intro-cta:focus-visible {
            outline: 3px solid #fff;
            outline-offset: 4px;
        }

        .intro-caption {
            color: rgba(255, 255, 255, .78);
            font-size: .79rem;
        }

        .benefits {
            display: grid;
            gap: 14px;
            margin: 25px 0 0;
            padding: 0;
            list-style: none;
        }

        .benefits li {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #494154;
            font-size: .9rem;
            font-weight: 600;
        }

        .check {
            width: 25px;
            height: 25px;
            display: grid;
            flex: 0 0 25px;
            place-items: center;
            border: 1px solid rgba(243, 201, 105, .48);
            border-radius: 50%;
            background: rgba(243, 201, 105, .15);
            color: #ffe6a4;
            font-size: .82rem;
            font-weight: 800;
        }

        .signup-card {
            position: relative;
            isolation: isolate;
            width: 100%;
            max-width: 440px;
            justify-self: end;
            padding: clamp(30px, 4.5vw, 46px);
            border: 1px solid rgba(255, 255, 255, .9);
            border-radius: 28px;
            background: linear-gradient(145deg, #fff 0%, #fbf9ff 100%);
            box-shadow: 0 28px 80px rgba(67, 39, 105, .14);
        }

        .signup-card::before {
            position: absolute;
            z-index: -1;
            top: -9px;
            right: 28px;
            left: 28px;
            height: 18px;
            border-radius: 20px 20px 0 0;
            background: linear-gradient(90deg, #d9c7fb, #f3d996);
            content: "";
        }

        .card-kicker {
            margin: 0 0 7px;
            color: var(--purple);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        h2 {
            margin: 0;
            color: #241a35;
            font-size: 1.85rem;
            letter-spacing: -.045em;
        }

        .card-copy {
            margin: 9px 0 27px;
            color: var(--muted);
            font-size: .94rem;
            line-height: 1.6;
        }

        .form-field {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #342a43;
            font-size: .88rem;
            font-weight: 700;
        }

        input {
            width: 100%;
            min-height: 51px;
            padding: 0 14px;
            border: 1px solid #ded9e7;
            border-radius: 11px;
            outline: none;
            background: #fff;
            color: #241a35;
            font: inherit;
            font-size: .94rem;
            transition: border-color .18s ease, box-shadow .18s ease;
        }

        input::placeholder {
            color: #a29baa;
        }

        input:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, .14);
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 75px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 13px;
            padding: 6px 0 6px 8px;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--purple);
            cursor: pointer;
            font: inherit;
            font-size: .8rem;
            font-weight: 700;
        }

        .password-hint {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: .78rem;
        }

        .submit-button {
            width: 100%;
            min-height: 52px;
            margin-top: 5px;
            border: 0;
            border-radius: 11px;
            background: var(--purple);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: .96rem;
            font-weight: 750;
            transition: background .18s ease, transform .18s ease;
        }

        .submit-button:hover {
            transform: translateY(-1px);
            background: var(--purple-dark);
        }

        .form-message {
            margin: 15px 0 0;
            color: var(--purple-dark);
            font-size: .87rem;
            line-height: 1.5;
        }

        .privacy-note {
            margin: 17px 0 0;
            color: #898292;
            font-size: .76rem;
            line-height: 1.5;
            text-align: center;
        }

        .text-link {
            color: var(--purple);
            font-weight: 700;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .menu-section {
            width: min(1120px, calc(100% - 48px));
            margin: 0 auto;
            padding: clamp(24px, 4vw, 46px);
            overflow: hidden;
            border: 1px solid rgba(188, 145, 255, .24);
            border-radius: 30px;
            background:
                radial-gradient(ellipse at 2% 2%, rgba(119, 63, 193, .3), transparent 34%),
                radial-gradient(ellipse at 100% 42%, rgba(92, 45, 154, .22), transparent 32%),
                linear-gradient(145deg, #100e15, #1a1223 52%, #100e15);
            box-shadow: 0 30px 80px rgba(20, 12, 31, .3);
        }

        .menu-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .menu-heading h2 {
            margin-top: 8px;
            font-size: clamp(2rem, 4vw, 2.7rem);
            color: #fff;
        }

        .menu-heading .card-kicker {
            color: #d3b8ff;
        }

        .menu-heading p:last-child {
            max-width: 390px;
            margin: 0 0 4px;
            color: #d0c8db;
            line-height: 1.6;
        }

        .nav-button:focus-visible,
        .add-to-cart:focus-visible {
            outline: 3px solid rgba(139, 92, 246, .4);
            outline-offset: 3px;
        }

        .food-subcategory {
            margin-top: 44px;
        }

        .food-subcategory h4 {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            color: #fff;
            font-size: 1.35rem;
            letter-spacing: -.035em;
        }

        .food-subcategory h4::after {
            height: 1px;
            flex: 1;
            background: linear-gradient(90deg, rgba(201, 168, 255, .66), transparent);
            content: "";
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 270px), 1fr));
            gap: 18px;
            margin: 18px 0 38px;
        }

        .dish-card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 365px;
            padding: 0 23px 23px;
            overflow: hidden;
            border: 1px solid rgba(216, 196, 241, .2);
            border-radius: 18px;
            background: linear-gradient(155deg, #241a30, #18131e);
            box-shadow: 0 14px 32px rgba(0, 0, 0, .24);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .dish-card:hover {
            transform: translateY(-5px);
            border-color: rgba(194, 157, 255, .72);
            box-shadow: 0 22px 40px rgba(0, 0, 0, .35), 0 0 24px rgba(109, 40, 217, .14);
        }

        .dish-image {
            display: block;
            width: calc(100% + 46px);
            height: 190px;
            margin: 0 -23px 20px;
            border-radius: 17px 17px 0 0;
            background: #eee8f5;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .dish-card:hover .dish-image {
            transform: scale(1.035);
        }

        .dish-category {
            align-self: flex-start;
            margin: 0 0 12px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(139, 92, 246, .22);
            color: #e3d3ff;
            font-size: .73rem;
            font-weight: 750;
        }

        .dish-card h3 {
            margin: 0;
            color: #fff;
            font-size: 1.15rem;
        }

        .dish-description {
            flex: 1;
            margin: 9px 0 19px;
            color: #c5bccf;
            font-size: .88rem;
            line-height: 1.6;
        }

        .dish-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .dish-price {
            color: #fff;
            font-weight: 800;
        }

        .preference-choice {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            color: #e9e2f0;
            cursor: pointer;
            font-size: .85rem;
            font-weight: 650;
        }

        .preference-choice input {
            width: 17px;
            min-height: 17px;
            height: 17px;
            margin: 0;
            accent-color: var(--purple);
        }

        .add-to-cart {
            min-height: 42px;
            padding: 0 15px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(135deg, #7c3aed, #5b21b6);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: .85rem;
            font-weight: 750;
            box-shadow: 0 6px 14px rgba(91, 33, 182, .16);
            transition: background .18s ease, transform .18s ease, box-shadow .18s ease;
        }

        .add-to-cart:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #6d28d9, #3b0764);
            box-shadow: 0 9px 18px rgba(91, 33, 182, .24);
        }

        .order-form {
            padding: clamp(23px, 4vw, 38px);
            border: 1px solid rgba(216, 196, 241, .2);
            border-radius: 22px;
            background: rgba(14, 12, 18, .72);
            box-shadow: 0 18px 50px rgba(0, 0, 0, .22);
        }

        .order-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(280px, 320px);
            align-items: start;
            gap: 24px;
        }

        .catalog-column {
            min-width: 0;
        }

        .cart-panel {
            position: sticky;
            top: 104px;
            margin: 0 0 30px;
            padding: 23px;
            border: 1px solid rgba(194, 157, 255, .35);
            border-radius: 18px;
            background: linear-gradient(150deg, #281b39, #19131f);
            box-shadow: 0 18px 40px rgba(0, 0, 0, .3);
        }

        .cart-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .cart-heading h3 {
            margin: 0;
            color: #fff;
            font-size: 1.15rem;
        }

        .cart-count {
            display: inline-block;
            margin-top: 5px;
            color: #c8bdd5;
            font-size: .83rem;
        }

        .clear-cart {
            padding: 7px 10px;
            border: 1px solid rgba(255, 255, 255, .24);
            border-radius: 8px;
            background: rgba(255, 255, 255, .08);
            color: #f5efff;
            cursor: pointer;
            font: inherit;
            font-size: .8rem;
            font-weight: 700;
        }

        .clear-cart:disabled {
            cursor: not-allowed;
            opacity: .5;
        }

        .cart-items {
            display: grid;
            gap: 10px;
            margin: 18px 0;
            padding: 0;
            list-style: none;
        }

        .cart-empty {
            color: #c8bdd5;
            font-size: .88rem;
        }

        .cart-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, .12);
        }

        .cart-item-name {
            color: #fff;
            font-size: .88rem;
            font-weight: 650;
        }

        .cart-item-price {
            display: block;
            margin-top: 4px;
            color: #c8bdd5;
            font-size: .8rem;
        }

        .cart-quantity {
            display: inline-flex;
            align-items: center;
            gap: 9px;
        }

        .cart-quantity button {
            width: 30px;
            height: 30px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 8px;
            background: rgba(255, 255, 255, .08);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-size: 1rem;
            font-weight: 750;
        }

        .cart-quantity span {
            min-width: 16px;
            color: #fff;
            font-size: .88rem;
            font-weight: 750;
            text-align: center;
        }

        .cart-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, .16);
            color: #e8e1ef;
            font-size: .94rem;
        }

        .cart-total strong {
            color: #e1caff;
            font-size: 1.15rem;
        }

        .order-form h3 {
            margin: 0 0 8px;
            color: #fff;
            font-size: 1.35rem;
            letter-spacing: -.03em;
        }

        .order-form-intro {
            margin: 0 0 25px;
            color: #c5bccf;
            font-size: .9rem;
            line-height: 1.6;
        }

        #cardapio .order-form label,
        #cardapio .rating-group legend,
        #cardapio .checkout-fieldset legend {
            color: #f3eef8;
        }

        #cardapio .order-form input:not([type="checkbox"]):not([type="radio"]),
        #cardapio .order-form textarea {
            border-color: rgba(224, 207, 245, .24);
            background: #17131d;
            color: #fff;
        }

        #cardapio .order-form input::placeholder,
        #cardapio .order-form textarea::placeholder {
            color: #9c91aa;
        }

        #cardapio .checkout-panel {
            border-color: rgba(194, 157, 255, .28);
            background: linear-gradient(145deg, #21172d, #17121c);
        }

        #cardapio .checkout-panel > h3 {
            color: #fff;
        }

        #cardapio .checkout-intro,
        #cardapio .checkout-option small {
            color: #c5bccf;
        }

        #cardapio .checkout-option,
        #cardapio .checkout-detail {
            border-color: rgba(224, 207, 245, .2);
            background: #19141f;
        }

        #cardapio .checkout-option strong,
        #cardapio .checkout-detail p {
            color: #f3eef8;
        }

        #cardapio .checkout-subtotal {
            border-color: rgba(255, 255, 255, .16);
            color: #fff;
        }

        #cardapio .order-message {
            color: #f0e5ff;
        }

        #cardapio .menu-disclaimer {
            color: #bfb4cc;
        }

        .order-form .form-field {
            margin: 24px 0 0;
        }

        .preference-options {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px 18px;
        }

        .rating-group {
            display: block;
            margin: 0;
            padding: 0;
            border: 0;
        }

        .rating-group legend {
            margin-bottom: 12px;
            color: #342a43;
            font-size: .88rem;
            font-weight: 700;
        }

        .rating-options {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 6px;
        }

        .rating-option {
            position: relative;
            display: inline-flex;
            margin: 0;
            cursor: pointer;
        }

        .rating-option input {
            position: absolute;
            width: 1px;
            min-height: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .rating-star {
            color: #c9c3d2;
            font-size: 2rem;
            line-height: 1;
            transition: color .15s ease;
        }

        .rating-option:hover .rating-star,
        .rating-option:hover ~ .rating-option .rating-star,
        .rating-option:has(input:checked) .rating-star,
        .rating-option:has(input:checked) ~ .rating-option .rating-star {
            color: #f0a51b;
        }

        .rating-option input:focus-visible + .rating-star {
            outline: 2px solid var(--purple);
            outline-offset: 3px;
        }

        .order-form textarea {
            width: 100%;
            min-height: 110px;
            padding: 13px 14px;
            border: 1px solid #ded9e7;
            border-radius: 11px;
            outline: none;
            background: #fff;
            color: #241a35;
            font: inherit;
            font-size: .94rem;
            resize: vertical;
        }

        .order-form textarea:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 0 4px rgba(139, 92, 246, .14);
        }

        .order-form textarea::placeholder {
            color: #a29baa;
        }

        .order-message {
            margin: 16px 0 0;
            color: var(--purple-dark);
            font-size: .9rem;
            line-height: 1.6;
            white-space: pre-line;
        }

        .checkout-panel {
            margin-top: 25px;
            padding: clamp(20px, 4vw, 30px);
            border: 1px solid #e8defa;
            border-radius: 17px;
            background: #faf8ff;
        }

        .checkout-panel > h3 {
            margin: 0;
            color: #241a35;
            font-size: 1.35rem;
        }

        .checkout-intro {
            margin: 7px 0 22px;
            color: var(--muted);
            font-size: .87rem;
            line-height: 1.5;
        }

        .checkout-fieldset {
            margin: 22px 0 0;
            padding: 0;
            border: 0;
        }

        .checkout-fieldset legend {
            margin-bottom: 12px;
            color: #342a43;
            font-size: .94rem;
            font-weight: 750;
        }

        .checkout-choices {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
            gap: 12px;
        }

        .checkout-option {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            min-height: 74px;
            padding: 14px;
            border: 1px solid #e2d9ef;
            border-radius: 12px;
            background: #fff;
            cursor: pointer;
        }

        .checkout-option:has(input:checked) {
            border-color: #9a7ad0;
            box-shadow: 0 0 0 2px rgba(109, 40, 217, .08);
        }

        .checkout-option input {
            width: 18px;
            min-width: 18px;
            min-height: 18px;
            height: 18px;
            margin: 3px 0 0;
            padding: 0;
            accent-color: var(--purple);
        }

        .checkout-option strong {
            display: block;
            margin-bottom: 4px;
            color: #342a43;
            font-size: .88rem;
        }

        .checkout-option small {
            display: block;
            color: var(--muted);
            font-size: .77rem;
            line-height: 1.4;
        }

        .checkout-detail {
            margin-top: 16px;
            padding: 16px;
            border: 1px solid #e2d9ef;
            border-radius: 12px;
            background: #fff;
        }

        .checkout-detail p {
            margin: 0;
            color: #494154;
            font-size: .85rem;
            line-height: 1.5;
        }

        .checkout-detail .form-field {
            margin: 14px 0 0;
        }

        .checkout-subtotal {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            margin: 24px 0 0;
            padding-top: 16px;
            border-top: 1px solid #e2d9ef;
            color: #342a43;
            font-weight: 750;
        }

        .checkout-actions {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            gap: 12px;
        }

        .checkout-actions .submit-button {
            margin-top: 20px;
        }

        .checkout-back {
            align-self: end;
            min-height: 52px;
            margin-top: 20px;
            padding: 0 16px;
            border: 1px solid #e0d5ef;
            border-radius: 11px;
            background: #fff;
            color: var(--purple-dark);
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }

        .qr-demo {
            display: grid;
            width: 148px;
            height: 148px;
            margin: 14px auto;
            place-items: center;
            border: 8px solid #fff;
            outline: 1px solid #ded9e7;
            background:
                linear-gradient(90deg, #241a35 12px, transparent 12px) 0 0 / 28px 28px,
                linear-gradient(#241a35 12px, transparent 12px) 0 0 / 28px 28px,
                linear-gradient(45deg, #241a35 25%, #fff 25%, #fff 50%, #241a35 50%, #241a35 75%, #fff 75%) 0 0 / 18px 18px;
            color: #fff;
            font-size: .75rem;
            font-weight: 900;
            letter-spacing: .12em;
            text-shadow: 0 1px 3px #000;
        }

        .checkout-warning {
            color: #76520e !important;
        }

        .menu-disclaimer {
            margin: 18px 0 0;
            color: #898292;
            font-size: .78rem;
            line-height: 1.5;
        }

        .cart-nav-count {
            display: inline-grid;
            min-width: 21px;
            height: 21px;
            margin-left: 3px;
            padding: 0 5px;
            place-items: center;
            border-radius: 999px;
            background: var(--purple-light);
            color: var(--purple-dark);
            font-size: .72rem;
        }

        .account-switch {
            margin: 18px 0 0;
            color: var(--muted);
            font-size: .87rem;
            text-align: center;
        }

        .mode-toggle {
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--purple);
            cursor: pointer;
            font: inherit;
            font-weight: 750;
        }

        .mode-toggle:hover {
            text-decoration: underline;
        }

        .welcome-panel {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin: 0 0 34px;
            padding: 24px 28px;
            border: 1px solid #e8defa;
            border-radius: 18px;
            background: linear-gradient(110deg, #f1eafe, #fff);
        }

        .welcome-panel h2 {
            margin: 6px 0;
            color: var(--purple-dark);
            font-size: clamp(1.45rem, 3vw, 2rem);
        }

        .welcome-panel p {
            margin: 0;
            color: var(--muted);
            line-height: 1.55;
        }

        .change-account {
            flex: 0 0 auto;
            padding: 10px 15px;
            border: 1px solid #d8c8f2;
            border-radius: 10px;
            background: #fff;
            color: var(--purple-dark);
            cursor: pointer;
            font: inherit;
            font-size: .85rem;
            font-weight: 700;
        }

        .change-account:hover {
            background: var(--purple-light);
        }

        #cardapio .welcome-panel {
            border-color: rgba(194, 157, 255, .35);
            background: linear-gradient(110deg, #392451, #21172d);
            box-shadow: 0 14px 36px rgba(0, 0, 0, .2);
        }

        #cardapio .welcome-panel .card-kicker {
            color: #d3b8ff;
        }

        #cardapio .welcome-panel h2 {
            color: #fff;
        }

        #cardapio .welcome-panel p:not(.card-kicker) {
            color: #d0c8db;
        }

        #cardapio .change-account {
            border-color: rgba(255, 255, 255, .45);
            background: #fff;
            color: #351c50;
        }

        #cardapio .change-account:hover {
            background: #eee5fa;
        }

        .nav-button {
            padding: 0;
            border: 0;
            background: transparent;
            color: var(--purple-dark);
            cursor: pointer;
            font: inherit;
            font-size: .92rem;
            font-weight: 700;
        }

        .nav-button:hover {
            text-decoration: underline;
        }

        .admin-section {
            width: min(1120px, calc(100% - 48px));
            margin: 0 auto;
            padding: 35px 0 82px;
        }

        .admin-login-card {
            max-width: 460px;
            margin: 25px auto;
            padding: clamp(26px, 5vw, 42px);
            border: 1px solid rgba(226, 217, 240, .9);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 50px rgba(67, 39, 105, .09);
        }

        .admin-login-card h2,
        .admin-dashboard h2 {
            margin: 0;
            color: #241a35;
            letter-spacing: -.04em;
        }

        .admin-login-card .card-copy {
            margin-bottom: 22px;
        }

        .admin-error {
            margin: 12px 0 0;
            color: #b42318;
            font-size: .88rem;
        }

        .admin-back {
            width: 100%;
            margin-top: 12px;
            padding: 11px 16px;
            border: 1px solid #e0d5ef;
            border-radius: 10px;
            background: #fff;
            color: var(--purple-dark);
            cursor: pointer;
            font: inherit;
            font-weight: 700;
        }

        .admin-dashboard {
            display: grid;
            gap: 24px;
        }

        .admin-dashboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .admin-dashboard-header p {
            margin: 7px 0 0;
            color: var(--muted);
        }

        .admin-logout {
            padding: 10px 15px;
            border: 1px solid #e0d5ef;
            border-radius: 10px;
            background: #fff;
            color: var(--purple-dark);
            cursor: pointer;
            font: inherit;
            font-size: .86rem;
            font-weight: 700;
        }

        .admin-demo-note {
            margin: 0;
            padding: 13px 16px;
            border: 1px solid #f1d8a8;
            border-radius: 11px;
            background: #fff9eb;
            color: #76520e;
            font-size: .86rem;
            line-height: 1.5;
        }

        .profit-metrics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .profit-metric {
            padding: 23px;
            border: 1px solid #e8e1f1;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(67, 39, 105, .05);
        }

        .profit-metric span {
            color: var(--muted);
            font-size: .86rem;
        }

        .profit-metric strong {
            display: block;
            margin-top: 10px;
            color: #342a43;
            font-size: clamp(1.45rem, 3vw, 1.9rem);
            letter-spacing: -.04em;
        }

        .profit-metric.is-profit {
            border-color: #d7c5f2;
            background: linear-gradient(135deg, #f3edff, #fff);
        }

        .profit-metric.is-profit strong {
            color: var(--purple-dark);
        }

        .profit-chart {
            padding: clamp(20px, 4vw, 32px);
            border: 1px solid #e8e1f1;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(67, 39, 105, .05);
        }

        .profit-chart h3 {
            margin: 0;
            color: #241a35;
            font-size: 1.2rem;
        }

        .profit-chart > p {
            margin: 7px 0 24px;
            color: var(--muted);
            font-size: .87rem;
        }

        .profit-chart-bars {
            display: grid;
            height: 245px;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            align-items: stretch;
            gap: 12px;
            padding-top: 14px;
            border-bottom: 1px solid #e8e1f1;
            background: repeating-linear-gradient(to bottom, transparent 0, transparent 59px, #f1edf6 60px);
        }

        .profit-chart-column {
            display: grid;
            min-width: 0;
            grid-template-rows: 20px 1fr 22px;
            justify-items: center;
            gap: 6px;
        }

        .profit-chart-value,
        .profit-chart-day {
            color: var(--muted);
            font-size: .72rem;
            text-align: center;
        }

        .profit-chart-track {
            display: flex;
            width: min(100%, 42px);
            height: 100%;
            align-items: end;
        }

        .profit-chart-bar {
            width: 100%;
            height: var(--bar-height);
            border-radius: 8px 8px 2px 2px;
            background: linear-gradient(180deg, #a78bfa, #6d28d9);
        }

        .admin-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .admin-card {
            min-width: 0;
            padding: clamp(18px, 3vw, 25px);
            border: 1px solid #e8e1f1;
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(67, 39, 105, .05);
        }

        .admin-card h3 {
            margin: 0;
            color: #241a35;
            font-size: 1.08rem;
        }

        .admin-card-intro {
            margin: 6px 0 20px;
            color: var(--muted);
            font-size: .83rem;
            line-height: 1.5;
        }

        .admin-status-list,
        .inventory-list {
            display: grid;
            gap: 15px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .admin-status-row,
        .inventory-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            color: #494154;
            font-size: .87rem;
        }

        .admin-status-row strong {
            color: #241a35;
        }

        .status-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #8b5cf6;
        }

        .status-dot.preparing {
            background: #f0a51b;
        }

        .status-dot.ready {
            background: #24936e;
        }

        .status-dot.cancelled,
        .inventory-row.is-low .inventory-quantity {
            background: #d34b4b;
        }

        .inventory-row {
            padding-bottom: 12px;
            border-bottom: 1px solid #f0edf4;
        }

        .inventory-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .inventory-quantity {
            padding: 5px 9px;
            border-radius: 999px;
            background: #fff2d6;
            color: #76520e;
            font-size: .75rem;
            font-weight: 750;
        }

        .inventory-row.is-low .inventory-quantity {
            color: #fff;
        }

        .admin-table-wrap {
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            min-width: 600px;
            border-collapse: collapse;
            color: #494154;
            font-size: .84rem;
            text-align: left;
        }

        .admin-table th,
        .admin-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #f0edf4;
        }

        .admin-table th {
            color: var(--muted);
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .admin-table td strong {
            color: #241a35;
        }

        .order-status {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 999px;
            background: #e8f5ed;
            color: #236a3d;
            font-size: .74rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .order-status.in-progress {
            background: #fff2d6;
            color: #76520e;
        }

        .order-status.waiting {
            background: #eee8ff;
            color: #56319a;
        }

        .review-score {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 16px;
        }

        .review-score strong {
            color: var(--purple-dark);
            font-size: 1.8rem;
        }

        .review-stars {
            color: #e7a628;
            letter-spacing: .08em;
        }

        .review-score span:last-child {
            color: var(--muted);
            font-size: .8rem;
        }

        .review-quote {
            margin: 0;
            padding: 12px 0;
            border-top: 1px solid #f0edf4;
            color: #494154;
            font-size: .85rem;
            line-height: 1.55;
        }

        .review-quote cite {
            display: block;
            margin-top: 5px;
            color: var(--muted);
            font-size: .77rem;
            font-style: normal;
        }

        @media (max-width: 760px) {
            .order-layout {
                grid-template-columns: 1fr;
            }

            .cart-panel {
                position: static;
            }

            .site-header {
                height: auto;
                min-height: 72px;
                flex-wrap: wrap;
                gap: 10px;
                padding: 12px 0;
                border-bottom: 1px solid rgba(226, 217, 240, .7);
            }

            .header-nav {
                width: 100%;
                justify-content: space-between;
            }

            .page-content {
                min-height: auto;
                grid-template-columns: 1fr;
                gap: 42px;
                padding-top: 43px;
            }

            .intro {
                min-height: 490px;
                text-align: center;
            }

            .intro-copy {
                margin: 0 auto;
            }

            .intro-actions {
                justify-content: center;
            }

            .benefits {
                width: fit-content;
                margin-right: auto;
                margin-left: auto;
                text-align: left;
            }

            .signup-card {
                justify-self: center;
            }

            .menu-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .welcome-panel {
                align-items: flex-start;
                flex-direction: column;
            }

            .profit-metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-info-grid {
                grid-template-columns: 1fr;
            }

            .admin-dashboard-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 420px) {
            .site-header,
            .page-content {
                width: min(100% - 32px, 1120px);
            }

            .header-link {
                font-size: .82rem;
            }

            .header-nav {
                gap: 14px;
            }

            .nav-button {
                font-size: .82rem;
            }

            h1 {
                font-size: 2.5rem;
            }

            .signup-card {
                padding: 27px 22px;
            }

            .preference-options {
                grid-template-columns: 1fr;
            }

            .profit-metrics {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <a class="brand" href="/" aria-label="Bonjuar, página inicial">
            <span class="brand-mark" aria-hidden="true">B</span>
            <span>bonjuar</span>
        </a>
        <nav class="header-nav" aria-label="Navegação principal">
            <a class="header-link" id="menu-nav-link" href="#cardapio" hidden>Cardápio</a>
            <a class="header-link" id="cart-nav-link" href="#carrinho" hidden>Carrinho <span class="cart-nav-count"
                    id="cart-nav-count">0</span></a>
            <a class="header-link" id="access-nav-link" href="#cadastro">Entrar <span aria-hidden="true">→</span></a>
            <button class="nav-button" id="admin-open" type="button">Área administrativa</button>
        </nav>
    </header>

    <main class="page-content">
        <section class="intro" aria-labelledby="headline">
            <span class="eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span>Seu momento, do seu jeito</span>
            <h1 id="headline">Sabores que encantam, <span>momentos que ficam.</span></h1>
            <p class="intro-copy">
                Uma experiência em cada sabor — escolha seus favoritos e transforme sua refeição em um momento especial.
            </p>
            <ul class="benefits">
                <li><span class="check" aria-hidden="true">1</span> Escolha seus pratos favoritos no cardápio</li>
                <li><span class="check" aria-hidden="true">2</span> Diga quais ingredientes prefere retirar</li>
                <li><span class="check" aria-hidden="true">3</span> Avalie e deixe um comentário sobre o pedido</li>
            </ul>
            <div class="intro-actions">
                <a class="intro-cta" href="#cadastro">Quero pedir agora <span aria-hidden="true">→</span></a>
                <span class="intro-caption">Seu próximo sabor favorito está aqui.</span>
            </div>
        </section>

        <section class="signup-card" id="cadastro" aria-labelledby="signup-title">
            <p class="card-kicker">Acesso rápido</p>
            <h2 id="signup-title">Entrar no Bonjuar</h2>
            <p class="card-copy" id="access-copy">Informe seu e-mail e sua senha para ir direto ao cardápio.</p>

            <form id="signup-form">
                <div class="form-field">
                    <label for="email">E-mail</label>
                    <input id="email" name="email" type="email" autocomplete="email" placeholder="voce@exemplo.com"
                        required>
                </div>
                <div class="form-field">
                    <label for="password">Senha</label>
                    <div class="password-wrap">
                        <input id="password" name="password" type="password" autocomplete="current-password"
                            placeholder="Digite sua senha" required>
                        <button class="password-toggle" id="password-toggle" type="button" aria-controls="password"
                            aria-pressed="false">Mostrar</button>
                    </div>
                    <p class="password-hint" id="password-hint" hidden>Use pelo menos 8 caracteres para criar sua conta.</p>
                </div>
                <button class="submit-button" id="access-submit" type="submit">Entrar e ver cardápio</button>
                <p class="account-switch">
                    <span id="mode-prompt">Ainda não tem conta?</span>
                    <button class="mode-toggle" id="mode-toggle" type="button">Criar conta</button>
                </p>
            </form>

            <p class="privacy-note">
                Acesso demonstrativo: não verificamos nem guardamos sua senha. Ao continuar, você verá o cardápio.
            </p>
        </section>
    </main>

    <section class="menu-section" id="cardapio" aria-labelledby="menu-title" hidden>
        <div class="welcome-panel" id="welcome-panel" aria-live="polite" hidden>
            <div>
                <p class="card-kicker">Acesso demonstrativo</p>
                <h2 id="welcome-title">Bem-vindo ao Bonjuar!</h2>
                <p id="welcome-copy">Seu cardápio está pronto. Escolha os pratos e personalize seu pedido.</p>
            </div>
            <button class="change-account" id="change-account" type="button">Voltar ao acesso</button>
        </div>
        <div class="menu-heading">
            <div>
                <p class="card-kicker">Feito para você</p>
                <h2 id="menu-title">Nosso cardápio</h2>
            </div>
            <p>Uma experiência em cada sabor. Escolha seus pratos e conte como prefere receber seu pedido.</p>
        </div>

        <form class="order-form" id="order-form">
            <div class="order-layout">
                <div class="catalog-column">
                    <section class="food-menu" aria-labelledby="food-menu-title">
                <h3 id="food-menu-title">Pratos principais</h3>
                <p class="order-form-intro">Escolha entre as opções da casa e adicione ao carrinho.</p>
                <div class="menu-grid">
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/prato-da-casa.jpg') }}"
                            alt="Prato servido com frango grelhado e vegetais" loading="lazy" decoding="async">
                        <p class="dish-category">Favorito da casa</p>
                        <h3>Prato da Casa</h3>
                        <p class="dish-description">Arroz, feijão, frango grelhado e salada fresca.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 28,90</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Prato da Casa"
                                data-price="2890">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/massa-cremosa.jpg') }}"
                            alt="Massa com molho cremoso, tomate e ervas" loading="lazy" decoding="async">
                        <p class="dish-category">Especial</p>
                        <h3>Massa Cremosa</h3>
                        <p class="dish-description">Massa ao molho cremoso com ervas e queijo.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 32,90</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Massa Cremosa"
                                data-price="3290">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/bowl-da-horta.jpg') }}"
                            alt="Bowl com folhas, tomate, abacate e legumes frescos" loading="lazy" decoding="async">
                        <p class="dish-category">Leve e gostoso</p>
                        <h3>Bowl da Horta</h3>
                        <p class="dish-description">Legumes frescos, folhas, grãos e molho da casa.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 25,90</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Bowl da Horta"
                                data-price="2590">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/lasanha.jpg') }}"
                            alt="Lasanha assada com molho e queijo gratinado" loading="lazy" decoding="async">
                        <p class="dish-category">Receita da casa</p>
                        <h3>Lasanha Caseira</h3>
                        <p class="dish-description">Camadas de massa, molho de tomate e queijo gratinado.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 34,90</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Lasanha Caseira"
                                data-price="3490">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/hamburguer.jpg') }}"
                            alt="Hambúrguer artesanal com queijo e salada" loading="lazy" decoding="async">
                        <p class="dish-category">Clássico</p>
                        <h3>Hambúrguer Artesanal</h3>
                        <p class="dish-description">Pão macio, hambúrguer grelhado, queijo e salada.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 31,90</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Hambúrguer Artesanal"
                                data-price="3190">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/pizza.jpg') }}"
                            alt="Pizza assada com queijo e ingredientes frescos" loading="lazy" decoding="async">
                        <p class="dish-category">Da casa</p>
                        <h3>Pizza da Casa</h3>
                        <p class="dish-description">Massa artesanal, queijo, tomate e manjericão fresco.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 39,90</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Pizza da Casa"
                                data-price="3990">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/frango-grelhado.jpg') }}"
                            alt="Frango grelhado servido com acompanhamentos" loading="lazy" decoding="async">
                        <p class="dish-category">Leve e saboroso</p>
                        <h3>Frango Grelhado</h3>
                        <p class="dish-description">Filé grelhado com arroz e legumes da estação.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 30,90</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Frango Grelhado"
                                data-price="3090">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/risoto.jpg') }}"
                            alt="Risoto cremoso preparado com ervas" loading="lazy" decoding="async">
                        <p class="dish-category">Especial</p>
                        <h3>Risoto de Ervas</h3>
                        <p class="dish-description">Risoto cremoso com ervas frescas e parmesão.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 36,90</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Risoto de Ervas"
                                data-price="3690">Adicionar ao carrinho</button>
                        </div>
                    </article>
                            <article class="dish-card">
                                <img class="dish-image" src="{{ asset('images/costela.jpg') }}"
                                    alt="Costela assada servida com acompanhamentos" loading="lazy" decoding="async">
                                <p class="dish-category">Da churrasqueira</p>
                                <h3>Costela ao Molho</h3>
                                <p class="dish-description">Costela assada lentamente, acompanhada de legumes e molho da casa.</p>
                                <div class="dish-footer">
                                    <span class="dish-price">R$ 42,90</span>
                                    <button class="add-to-cart" type="button" data-add-to-cart data-name="Costela ao Molho"
                                        data-price="4290">Adicionar ao carrinho</button>
                                </div>
                            </article>
                            <article class="dish-card">
                                <img class="dish-image" src="{{ asset('images/salmao-grelhado.jpg') }}"
                                    alt="Salmão grelhado servido com legumes" loading="lazy" decoding="async">
                                <p class="dish-category">Especial da casa</p>
                                <h3>Salmão Grelhado</h3>
                                <p class="dish-description">Salmão grelhado com legumes frescos e ervas.</p>
                                <div class="dish-footer">
                                    <span class="dish-price">R$ 44,90</span>
                                    <button class="add-to-cart" type="button" data-add-to-cart data-name="Salmão Grelhado"
                                        data-price="4490">Adicionar ao carrinho</button>
                                </div>
                            </article>
                </div>

            <section class="food-subcategory" aria-labelledby="drinks-title">
                <h4 id="drinks-title">Bebidas</h4>
                <div class="menu-grid">
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/suco-natural.jpg') }}"
                            alt="Suco de laranja natural servido gelado" loading="lazy" decoding="async">
                        <p class="dish-category">Natural</p>
                        <h3>Suco de Laranja</h3>
                        <p class="dish-description">Suco natural feito na hora, servido gelado.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 9,50</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Suco de Laranja"
                                data-price="950">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/cafe.jpg') }}"
                            alt="Café coado servido em uma xícara" loading="lazy" decoding="async">
                        <p class="dish-category">Quentinho</p>
                        <h3>Café Coado</h3>
                        <p class="dish-description">Café coado na hora, com aroma e sabor especiais.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 6,50</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Café Coado"
                                data-price="650">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/limonada.jpg') }}"
                            alt="Bebida cítrica gelada" loading="lazy" decoding="async">
                        <p class="dish-category">Refrescante</p>
                        <h3>Limonada</h3>
                        <p class="dish-description">Limonada gelada preparada na hora.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 8,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Limonada"
                                data-price="800">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/cha-gelado.jpg') }}"
                            alt="Chá gelado servido com gelo" loading="lazy" decoding="async">
                        <p class="dish-category">Gelado</p>
                        <h3>Chá Gelado</h3>
                        <p class="dish-description">Chá leve servido gelado para acompanhar sua refeição.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 7,50</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Chá Gelado"
                                data-price="750">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/agua-coco.jpg') }}"
                            alt="Água de coco natural servida gelada" loading="lazy" decoding="async">
                        <p class="dish-category">Natural</p>
                        <h3>Água de Coco</h3>
                        <p class="dish-description">Água de coco servida bem gelada.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 9,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Água de Coco"
                                data-price="900">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/coquetel-citrico.jpg') }}"
                            alt="Coquetel cítrico com fatia de limão" loading="lazy" decoding="async">
                        <p class="dish-category">Sem álcool</p>
                        <h3>Coquetel Cítrico</h3>
                        <p class="dish-description">Bebida cítrica refrescante, preparada sem álcool.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 12,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Coquetel Cítrico"
                                data-price="1200">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/refresco-morango.jpg') }}"
                            alt="Refresco gelado de morango e limão" loading="lazy" decoding="async">
                        <p class="dish-category">Com frutas</p>
                        <h3>Refresco de Morango</h3>
                        <p class="dish-description">Refresco gelado com morangos e toque cítrico.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 11,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Refresco de Morango"
                                data-price="1100">Adicionar ao carrinho</button>
                        </div>
                    </article>
                </div>
            </section>

            <section class="food-subcategory" aria-labelledby="cakes-title">
                <h4 id="cakes-title">Bolos</h4>
                <div class="menu-grid">
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/bolo-chocolate.jpg') }}"
                            alt="Bolo de chocolate coberto com ganache" loading="lazy" decoding="async">
                        <p class="dish-category">Feito na casa</p>
                        <h3>Bolo de Chocolate</h3>
                        <p class="dish-description">Fatia de bolo macio com cobertura de chocolate.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 12,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Bolo de Chocolate"
                                data-price="1200">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/cheesecake.jpg') }}"
                            alt="Fatia de cheesecake com cobertura de frutas" loading="lazy" decoding="async">
                        <p class="dish-category">Especial</p>
                        <h3>Cheesecake</h3>
                        <p class="dish-description">Fatia cremosa com uma leve cobertura de frutas.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 14,50</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Cheesecake"
                                data-price="1450">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/bolo-festa.jpg') }}"
                            alt="Bolo colorido de festa com camadas e cobertura" loading="lazy" decoding="async">
                        <p class="dish-category">Comemoração</p>
                        <h3>Bolo de Festa</h3>
                        <p class="dish-description">Fatia de bolo macio com camadas e cobertura cremosa.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 15,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Bolo de Festa"
                                data-price="1500">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/torta-frutas.jpg') }}"
                            alt="Sobremesa cremosa com morangos frescos" loading="lazy" decoding="async">
                        <p class="dish-category">Sobremesa</p>
                        <h3>Panna Cotta de Morango</h3>
                        <p class="dish-description">Sobremesa cremosa servida com morangos frescos.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 13,50</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Panna Cotta de Morango"
                                data-price="1350">Adicionar ao carrinho</button>
                        </div>
                    </article>
                </div>
            </section>

            <section class="food-subcategory" aria-labelledby="bread-title">
                <h4 id="bread-title">Pães</h4>
                <div class="menu-grid">
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/pao-artesanal.jpg') }}"
                            alt="Pães artesanais dourados recém-assados" loading="lazy" decoding="async">
                        <p class="dish-category">Artesanal</p>
                        <h3>Pão da Casa</h3>
                        <p class="dish-description">Pão artesanal de casca crocante e miolo macio.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 8,50</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Pão da Casa"
                                data-price="850">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/croissant.jpg') }}"
                            alt="Croissant folhado recém-assado" loading="lazy" decoding="async">
                        <p class="dish-category">Folhado</p>
                        <h3>Croissant</h3>
                        <p class="dish-description">Croissant amanteigado, leve e dourado.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 7,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Croissant"
                                data-price="700">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/pao-integral.jpg') }}"
                            alt="Pães integrais com grãos e sementes" loading="lazy" decoding="async">
                        <p class="dish-category">Com grãos</p>
                        <h3>Pão Integral</h3>
                        <p class="dish-description">Pão de fermentação natural com grãos e sementes.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 10,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Pão Integral"
                                data-price="1000">Adicionar ao carrinho</button>
                        </div>
                    </article>
                    <article class="dish-card">
                        <img class="dish-image" src="{{ asset('images/pao-forma.jpg') }}"
                            alt="Pão de forma artesanal fatiado" loading="lazy" decoding="async">
                        <p class="dish-category">Artesanal</p>
                        <h3>Pão de Forma</h3>
                        <p class="dish-description">Pão macio assado na casa, vendido em fatias.</p>
                        <div class="dish-footer">
                            <span class="dish-price">R$ 9,00</span>
                            <button class="add-to-cart" type="button" data-add-to-cart data-name="Pão de Forma"
                                data-price="900">Adicionar ao carrinho</button>
                        </div>
                    </article>
                </div>
            </section>

                    </section>

                </div>
                <section class="cart-panel" id="carrinho" aria-labelledby="cart-title">
                <div class="cart-heading">
                    <div>
                        <h3 id="cart-title">Seu carrinho</h3>
                        <span class="cart-count" id="cart-count">0 itens</span>
                    </div>
                    <button class="clear-cart" id="clear-cart" type="button" disabled>Esvaziar</button>
                </div>
                <ul class="cart-items" id="cart-items" aria-live="polite">
                    <li class="cart-empty">Seu carrinho está vazio. Adicione um prato para começar.</li>
                </ul>
                <div class="cart-total">
                    <span>Total do pedido</span>
                    <strong id="cart-total">R$ 0,00</strong>
                </div>
                </section>
            </div>

            <div class="form-field">
                <span class="card-kicker">Personalize</span>
                <h3>O que você não quer no pedido?</h3>
                <p class="order-form-intro">Marque os ingredientes que prefere retirar.</p>
                <div class="preference-options">
                    <label class="preference-choice"><input type="checkbox" name="remove" value="Cebola"> Sem cebola</label>
                    <label class="preference-choice"><input type="checkbox" name="remove" value="Pimenta"> Sem pimenta</label>
                    <label class="preference-choice"><input type="checkbox" name="remove" value="Molho"> Sem molho</label>
                    <label class="preference-choice"><input type="checkbox" name="remove" value="Queijo"> Sem queijo</label>
                </div>
                <label for="other-removal" style="margin-top: 17px">Outro ingrediente para retirar</label>
                <input id="other-removal" name="other-removal" type="text" placeholder="Escreva aqui (opcional)">
            </div>

            <div class="form-field">
                <fieldset class="rating-group">
                    <legend>Avalie sua experiência</legend>
                    <div class="rating-options">
                        <label class="rating-option" aria-label="5 estrelas">
                            <input type="radio" name="rating" value="5">
                            <span class="rating-star" aria-hidden="true">★</span>
                        </label>
                        <label class="rating-option" aria-label="4 estrelas">
                            <input type="radio" name="rating" value="4">
                            <span class="rating-star" aria-hidden="true">★</span>
                        </label>
                        <label class="rating-option" aria-label="3 estrelas">
                            <input type="radio" name="rating" value="3">
                            <span class="rating-star" aria-hidden="true">★</span>
                        </label>
                        <label class="rating-option" aria-label="2 estrelas">
                            <input type="radio" name="rating" value="2">
                            <span class="rating-star" aria-hidden="true">★</span>
                        </label>
                        <label class="rating-option" aria-label="1 estrela">
                            <input type="radio" name="rating" value="1">
                            <span class="rating-star" aria-hidden="true">★</span>
                        </label>
                    </div>
                </fieldset>
            </div>

            <div class="form-field">
                <label for="order-comment">Comentário sobre seu pedido</label>
                <textarea id="order-comment" name="comment"
                    placeholder="Conte como foi sua experiência ou deixe uma observação sobre o pedido."></textarea>
            </div>
            <section class="checkout-panel" id="checkout-panel" aria-labelledby="checkout-title" hidden>
                <h3 id="checkout-title">Entrega e pagamento</h3>
                <p class="checkout-intro">Escolha como receber e pagar seu pedido.</p>

                <fieldset class="checkout-fieldset" id="delivery-fieldset" disabled>
                    <legend>Como você quer receber?</legend>
                    <div class="checkout-choices">
                        <label class="checkout-option">
                            <input type="radio" name="fulfillment" value="courier" required>
                            <span>
                                <strong>Entrega por motoboy</strong>
                                <small>Informe o endereço para entrega.</small>
                            </span>
                        </label>
                        <label class="checkout-option">
                            <input type="radio" name="fulfillment" value="pickup">
                            <span>
                                <strong>Retirada no local</strong>
                                <small>Você busca o pedido no restaurante.</small>
                            </span>
                        </label>
                    </div>
                    <div class="checkout-detail" id="delivery-address" hidden>
                        <div class="form-field">
                            <label for="delivery-address-input">Endereço para entrega</label>
                            <input id="delivery-address-input" name="deliveryAddress" type="text"
                                autocomplete="street-address" placeholder="Rua, número e bairro" disabled>
                        </div>
                        <div class="form-field">
                            <label for="delivery-reference">Complemento ou ponto de referência (opcional)</label>
                            <input id="delivery-reference" name="deliveryReference" type="text"
                                placeholder="Apartamento, casa, referência" disabled>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="checkout-fieldset" id="payment-fieldset" disabled>
                    <legend>Forma de pagamento</legend>
                    <div class="checkout-choices">
                        <label class="checkout-option">
                            <input type="radio" name="paymentMethod" value="pix" required>
                            <span>
                                <strong>Pix</strong>
                                <small>Pagamento por QR Code.</small>
                            </span>
                        </label>
                        <label class="checkout-option">
                            <input type="radio" name="paymentMethod" value="card">
                            <span>
                                <strong>Cartão</strong>
                                <small>Crédito ou débito.</small>
                            </span>
                        </label>
                        <label class="checkout-option">
                            <input type="radio" name="paymentMethod" value="cash">
                            <span>
                                <strong>Dinheiro</strong>
                                <small>Pagamento na entrega ou retirada.</small>
                            </span>
                        </label>
                    </div>
                    <div class="checkout-detail" id="pix-payment-info" hidden>
                        <div class="qr-demo" role="img"
                            aria-label="Imagem ilustrativa de QR Code, não válida para pagamento">DEMO</div>
                        <p class="checkout-warning">QR Code ilustrativo, não pagável. Para receber Pix de verdade, é necessário configurar uma chave e integração de pagamento.</p>
                    </div>
                    <div class="checkout-detail" id="card-payment-info" hidden>
                        <p>O pagamento por cartão só será processado após integrar um provedor de pagamentos. Não informe os dados do seu cartão nesta demonstração.</p>
                    </div>
                    <div class="checkout-detail" id="cash-payment-info" hidden>
                        <div class="form-field">
                            <label for="cash-change">Precisa de troco para quanto? (opcional)</label>
                            <input id="cash-change" name="cashChange" type="number" min="0" step="0.01"
                                inputmode="decimal" placeholder="Ex.: 50,00" disabled>
                        </div>
                    </div>
                </fieldset>

                <p class="checkout-subtotal">
                    <span>Subtotal dos itens</span>
                    <strong id="checkout-subtotal">R$ 0,00</strong>
                </p>
                <p class="checkout-intro checkout-warning">A taxa de entrega será combinada com o restaurante e não está incluída neste subtotal.</p>
            </section>
            <div class="checkout-actions">
                <button class="checkout-back" id="checkout-back" type="button" hidden>Voltar ao pedido</button>
                <button class="submit-button" id="order-submit" type="submit">Continuar para pagamento</button>
            </div>
            <p class="order-message" id="order-message" role="status" aria-live="polite" hidden></p>
            <p class="menu-disclaimer">Demonstração sem banco de dados: o pedido será salvo somente neste navegador e dispositivo. Ele não será enviado ao restaurante e nenhum pagamento será processado.</p>
        </form>
    </section>

    <section class="admin-section" id="admin-area" hidden>
        <div class="admin-login-card" id="admin-login-panel">
            <p class="card-kicker">Acesso restrito</p>
            <h2>Área administrativa</h2>
            <p class="card-copy">Entre para consultar o resumo financeiro demonstrativo.</p>
            <form id="admin-login-form">
                <div class="form-field">
                    <label for="admin-password">Senha administrativa</label>
                    <input id="admin-password" type="password" autocomplete="current-password" required>
                </div>
                <button class="submit-button" type="submit">Entrar no painel</button>
                <p class="admin-error" id="admin-error" role="alert" hidden>Senha incorreta. Tente novamente.</p>
            </form>
            <p class="privacy-note">Senha de demonstração: <strong>admin123</strong>. Este acesso não é seguro para uso real.</p>
            <button class="admin-back" id="admin-back" type="button">Voltar</button>
        </div>

        <div class="admin-dashboard" id="admin-dashboard" hidden>
            <div class="admin-dashboard-header">
                <div>
                    <p class="card-kicker">Visão geral</p>
                    <h2>Painel administrativo</h2>
                    <p>Resumo financeiro da semana</p>
                </div>
                <button class="admin-logout" id="admin-logout" type="button">Sair do painel</button>
            </div>
            <p class="admin-demo-note">Faturamento, pedidos e ticket médio refletem somente os pedidos salvos neste navegador. Custos, lucro, gráficos e demais indicadores são exemplos fictícios, não representam vendas reais.</p>
            <div class="profit-metrics">
                <article class="profit-metric">
                    <span>Faturamento local</span>
                    <strong id="admin-revenue">R$ 0,00</strong>
                </article>
                <article class="profit-metric">
                    <span>Custos estimados (demo)</span>
                    <strong>R$ 1.650,00</strong>
                </article>
                <article class="profit-metric is-profit">
                    <span>Lucro estimado (demo)</span>
                    <strong>R$ 1.290,00</strong>
                </article>
                <article class="profit-metric">
                    <span>Pedidos salvos</span>
                    <strong id="admin-order-count">0</strong>
                </article>
                <article class="profit-metric">
                    <span>Ticket médio local</span>
                    <strong id="admin-average-ticket">R$ 0,00</strong>
                </article>
                <article class="profit-metric">
                    <span>Avaliação média (demo)</span>
                    <strong>4,8 / 5</strong>
                </article>
                <article class="profit-metric">
                    <span>Margem de lucro (demo)</span>
                    <strong>43,9%</strong>
                </article>
            </div>
            <section class="profit-chart" aria-labelledby="profit-chart-title">
                <h3 id="profit-chart-title">Gráfico de lucro diário</h3>
                <p>Lucro demonstrativo por dia da semana</p>
                <div class="profit-chart-bars" role="img"
                    aria-label="Lucro diário: segunda 110 reais, terça 135, quarta 190, quinta 160, sexta 210, sábado 245 e domingo 240.">
                    <div class="profit-chart-column">
                        <span class="profit-chart-value">R$ 110</span>
                        <div class="profit-chart-track"><span class="profit-chart-bar" style="--bar-height: 45%"></span></div>
                        <span class="profit-chart-day">Seg</span>
                    </div>
                    <div class="profit-chart-column">
                        <span class="profit-chart-value">R$ 135</span>
                        <div class="profit-chart-track"><span class="profit-chart-bar" style="--bar-height: 55%"></span></div>
                        <span class="profit-chart-day">Ter</span>
                    </div>
                    <div class="profit-chart-column">
                        <span class="profit-chart-value">R$ 190</span>
                        <div class="profit-chart-track"><span class="profit-chart-bar" style="--bar-height: 78%"></span></div>
                        <span class="profit-chart-day">Qua</span>
                    </div>
                    <div class="profit-chart-column">
                        <span class="profit-chart-value">R$ 160</span>
                        <div class="profit-chart-track"><span class="profit-chart-bar" style="--bar-height: 65%"></span></div>
                        <span class="profit-chart-day">Qui</span>
                    </div>
                    <div class="profit-chart-column">
                        <span class="profit-chart-value">R$ 210</span>
                        <div class="profit-chart-track"><span class="profit-chart-bar" style="--bar-height: 86%"></span></div>
                        <span class="profit-chart-day">Sex</span>
                    </div>
                    <div class="profit-chart-column">
                        <span class="profit-chart-value">R$ 245</span>
                        <div class="profit-chart-track"><span class="profit-chart-bar" style="--bar-height: 100%"></span></div>
                        <span class="profit-chart-day">Sáb</span>
                    </div>
                    <div class="profit-chart-column">
                        <span class="profit-chart-value">R$ 240</span>
                        <div class="profit-chart-track"><span class="profit-chart-bar" style="--bar-height: 98%"></span></div>
                        <span class="profit-chart-day">Dom</span>
                    </div>
                </div>
            </section>
            <div class="admin-info-grid">
                <section class="admin-card" aria-labelledby="order-status-title">
                    <h3 id="order-status-title">Situação dos pedidos</h3>
                    <p class="admin-card-intro">Acompanhamento dos pedidos recebidos nesta semana.</p>
                    <ul class="admin-status-list">
                        <li class="admin-status-row">
                            <span class="status-label"><span class="status-dot"></span>Concluídos</span>
                            <strong>54</strong>
                        </li>
                        <li class="admin-status-row">
                            <span class="status-label"><span class="status-dot preparing"></span>Em preparo</span>
                            <strong>7</strong>
                        </li>
                        <li class="admin-status-row">
                            <span class="status-label"><span class="status-dot ready"></span>Aguardando retirada</span>
                            <strong>3</strong>
                        </li>
                        <li class="admin-status-row">
                            <span class="status-label"><span class="status-dot cancelled"></span>Cancelados</span>
                            <strong>4</strong>
                        </li>
                    </ul>
                </section>

                <section class="admin-card" aria-labelledby="best-sellers-title">
                    <h3 id="best-sellers-title">Mais vendidos</h3>
                    <p class="admin-card-intro">Produtos com mais saídas no período.</p>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr><th>Produto</th><th>Unidades</th><th>Vendas</th></tr>
                            </thead>
                            <tbody>
                                <tr><td><strong>Prato da Casa</strong></td><td>28</td><td>R$ 809,20</td></tr>
                                <tr><td><strong>Massa Cremosa</strong></td><td>19</td><td>R$ 625,10</td></tr>
                                <tr><td><strong>Bowl da Horta</strong></td><td>12</td><td>R$ 310,80</td></tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <section class="admin-card" aria-labelledby="recent-orders-title">
                <h3 id="recent-orders-title">Pedidos recentes</h3>
                <p class="admin-card-intro">Pedidos registrados somente neste navegador e dispositivo.</p>
                <p class="admin-error" id="admin-orders-error" role="alert" hidden></p>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr><th>Pedido</th><th>Cliente</th><th>Resumo</th><th>Total</th><th>Status</th></tr>
                        </thead>
                        <tbody id="saved-orders-list">
                            <tr><td colspan="5">Nenhum pedido salvo neste navegador.</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <div class="admin-info-grid">
                <section class="admin-card" aria-labelledby="inventory-title">
                    <h3 id="inventory-title">Atenção ao estoque</h3>
                    <p class="admin-card-intro">Itens que precisam de conferência ou reposição.</p>
                    <ul class="inventory-list">
                        <li class="inventory-row is-low">
                            <span>Queijo muçarela</span>
                            <span class="inventory-quantity">2 kg · Repor</span>
                        </li>
                        <li class="inventory-row is-low">
                            <span>Suco de laranja</span>
                            <span class="inventory-quantity">3 un. · Repor</span>
                        </li>
                        <li class="inventory-row">
                            <span>Pães artesanais</span>
                            <span class="inventory-quantity">8 un. · Conferir</span>
                        </li>
                    </ul>
                </section>

                <section class="admin-card" aria-labelledby="reviews-title">
                    <h3 id="reviews-title">Experiência dos clientes</h3>
                    <p class="admin-card-intro">Resumo demonstrativo das avaliações recentes.</p>
                    <div class="review-score">
                        <strong>4,8</strong>
                        <span class="review-stars" aria-label="5 estrelas">★★★★★</span>
                        <span>46 avaliações</span>
                    </div>
                    <blockquote class="review-quote">
                        “Comida saborosa e veio exatamente como pedi.”
                        <cite>— Avaliação demonstrativa</cite>
                    </blockquote>
                    <blockquote class="review-quote">
                        “Gostei das opções e do cuidado no preparo.”
                        <cite>— Avaliação demonstrativa</cite>
                    </blockquote>
                </section>
            </div>
        </div>
    </section>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');
        const signupForm = document.getElementById('signup-form');
        const pageContent = document.querySelector('.page-content');
        const menuSection = document.getElementById('cardapio');
        const menuNavLink = document.getElementById('menu-nav-link');
        const cartNavLink = document.getElementById('cart-nav-link');
        const cartNavCount = document.getElementById('cart-nav-count');
        const accessNavLink = document.getElementById('access-nav-link');
        const welcomePanel = document.getElementById('welcome-panel');
        const modeToggle = document.getElementById('mode-toggle');
        const accessTitle = document.getElementById('signup-title');
        const accessCopy = document.getElementById('access-copy');
        const accessSubmit = document.getElementById('access-submit');
        const passwordHint = document.getElementById('password-hint');
        const modePrompt = document.getElementById('mode-prompt');
        const orderForm = document.getElementById('order-form');
        const orderMessage = document.getElementById('order-message');
        const checkoutPanel = document.getElementById('checkout-panel');
        const deliveryFieldset = document.getElementById('delivery-fieldset');
        const deliveryAddress = document.getElementById('delivery-address');
        const deliveryAddressInput = document.getElementById('delivery-address-input');
        const deliveryReferenceInput = document.getElementById('delivery-reference');
        const paymentFieldset = document.getElementById('payment-fieldset');
        const pixPaymentInfo = document.getElementById('pix-payment-info');
        const cardPaymentInfo = document.getElementById('card-payment-info');
        const cashPaymentInfo = document.getElementById('cash-payment-info');
        const cashChangeInput = document.getElementById('cash-change');
        const checkoutSubtotal = document.getElementById('checkout-subtotal');
        const checkoutSubmit = document.getElementById('order-submit');
        const checkoutBack = document.getElementById('checkout-back');
        const cartItemsList = document.getElementById('cart-items');
        const cartCount = document.getElementById('cart-count');
        const cartTotal = document.getElementById('cart-total');
        const clearCartButton = document.getElementById('clear-cart');
        const savedOrdersList = document.getElementById('saved-orders-list');
        const adminOrdersError = document.getElementById('admin-orders-error');
        const adminRevenue = document.getElementById('admin-revenue');
        const adminOrderCount = document.getElementById('admin-order-count');
        const adminAverageTicket = document.getElementById('admin-average-ticket');
        const adminArea = document.getElementById('admin-area');
        const adminOpenButton = document.getElementById('admin-open');
        const adminLoginPanel = document.getElementById('admin-login-panel');
        const adminLoginForm = document.getElementById('admin-login-form');
        const adminPasswordInput = document.getElementById('admin-password');
        const adminError = document.getElementById('admin-error');
        const adminDashboard = document.getElementById('admin-dashboard');
        const moneyFormatter = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });
        const ordersStorageKey = 'bonjuar.orders.v1';
        const cart = new Map();
        let isSignupMode = false;
        let hasCustomerAccess = false;
        let customerEmail = '';

        function formatMoney(amountInCents) {
            return moneyFormatter.format(amountInCents / 100);
        }

        function isStoredOrder(order) {
            return Boolean(
                order &&
                typeof order.id === 'string' &&
                typeof order.createdAt === 'string' &&
                typeof order.customerEmail === 'string' &&
                Array.isArray(order.items) &&
                order.items.length > 0 &&
                order.items.every((item) =>
                    item &&
                    typeof item.name === 'string' &&
                    Number.isSafeInteger(item.price) &&
                    item.price > 0 &&
                    Number.isSafeInteger(item.quantity) &&
                    item.quantity > 0
                ) &&
                Number.isSafeInteger(order.totalInCents) &&
                order.totalInCents === order.items.reduce((total, item) => total + item.price * item.quantity, 0) &&
                ['courier', 'pickup'].includes(order.fulfillment) &&
                ['pix', 'card', 'cash'].includes(order.paymentMethod) &&
                typeof order.deliveryAddress === 'string' &&
                typeof order.deliveryReference === 'string' &&
                typeof order.cashChange === 'string' &&
                typeof order.rating === 'string' &&
                Array.isArray(order.removals) &&
                order.removals.every((removal) => typeof removal === 'string') &&
                typeof order.comment === 'string'
            );
        }

        function loadSavedOrders() {
            let serializedOrders;
            try {
                serializedOrders = window.localStorage.getItem(ordersStorageKey);
            } catch (error) {
                throw new Error('O armazenamento local está indisponível neste navegador. Não foi possível acessar os pedidos.');
            }

            if (serializedOrders === null) {
                return [];
            }

            let orders;
            try {
                orders = JSON.parse(serializedOrders);
            } catch (error) {
                throw new Error('Os pedidos salvos estão corrompidos. Não alteramos esses dados para evitar perda.');
            }

            if (!Array.isArray(orders) || !orders.every(isStoredOrder)) {
                throw new Error('Os pedidos salvos têm formato inválido. Não alteramos esses dados para evitar perda.');
            }

            return orders;
        }

        function saveOrder(order) {
            if (!isStoredOrder(order)) {
                throw new Error('Os dados do pedido estão incompletos. Confira as informações e tente novamente.');
            }

            const orders = loadSavedOrders();
            orders.unshift(order);

            try {
                window.localStorage.setItem(ordersStorageKey, JSON.stringify(orders));
            } catch (error) {
                throw new Error('Não foi possível salvar o pedido neste navegador. Verifique o espaço disponível e as permissões de armazenamento.');
            }
        }

        function renderSavedOrders() {
            const orders = loadSavedOrders();
            savedOrdersList.replaceChildren();

            if (orders.length === 0) {
                const emptyRow = document.createElement('tr');
                const emptyCell = document.createElement('td');
                emptyCell.colSpan = 5;
                emptyCell.textContent = 'Nenhum pedido salvo neste navegador.';
                emptyRow.append(emptyCell);
                savedOrdersList.append(emptyRow);
            }

            orders.forEach((order) => {
                const row = document.createElement('tr');
                const orderCell = document.createElement('td');
                const orderId = document.createElement('strong');
                orderId.textContent = `#${order.id}`;
                orderCell.append(orderId);

                const customerCell = document.createElement('td');
                customerCell.textContent = order.customerEmail;

                const summaryCell = document.createElement('td');
                summaryCell.textContent = order.items
                    .map((item) => `${item.quantity}x ${item.name}`)
                    .join(', ');

                const totalCell = document.createElement('td');
                totalCell.textContent = formatMoney(order.totalInCents);

                const statusCell = document.createElement('td');
                const status = document.createElement('span');
                status.className = 'order-status';
                status.textContent = 'Salvo neste dispositivo';
                statusCell.append(status);

                row.append(orderCell, customerCell, summaryCell, totalCell, statusCell);
                savedOrdersList.append(row);
            });

            const revenueInCents = orders.reduce((total, order) => total + order.totalInCents, 0);
            adminRevenue.textContent = formatMoney(revenueInCents);
            adminOrderCount.textContent = String(orders.length);
            adminAverageTicket.textContent = formatMoney(
                orders.length === 0 ? 0 : Math.round(revenueInCents / orders.length)
            );
        }

        function renderCart() {
            cartItemsList.replaceChildren();

            let itemCount = 0;
            let totalInCents = 0;

            for (const item of cart.values()) {
                itemCount += item.quantity;
                totalInCents += item.price * item.quantity;

                const listItem = document.createElement('li');
                listItem.className = 'cart-item';

                const description = document.createElement('div');
                const itemName = document.createElement('span');
                itemName.className = 'cart-item-name';
                itemName.textContent = item.name;

                const itemPrice = document.createElement('span');
                itemPrice.className = 'cart-item-price';
                itemPrice.textContent = formatMoney(item.price * item.quantity);
                description.append(itemName, itemPrice);

                const quantityControls = document.createElement('div');
                quantityControls.className = 'cart-quantity';

                const decreaseButton = document.createElement('button');
                decreaseButton.type = 'button';
                decreaseButton.dataset.cartAction = 'decrease';
                decreaseButton.dataset.itemName = item.name;
                decreaseButton.setAttribute('aria-label', `Remover um ${item.name}`);
                decreaseButton.textContent = '−';

                const quantity = document.createElement('span');
                quantity.textContent = String(item.quantity);

                const increaseButton = document.createElement('button');
                increaseButton.type = 'button';
                increaseButton.dataset.cartAction = 'increase';
                increaseButton.dataset.itemName = item.name;
                increaseButton.setAttribute('aria-label', `Adicionar um ${item.name}`);
                increaseButton.textContent = '+';

                quantityControls.append(decreaseButton, quantity, increaseButton);
                listItem.append(description, quantityControls);
                cartItemsList.append(listItem);
            }

            if (itemCount === 0) {
                const emptyMessage = document.createElement('li');
                emptyMessage.className = 'cart-empty';
                emptyMessage.textContent = 'Seu carrinho está vazio. Adicione um prato para começar.';
                cartItemsList.append(emptyMessage);
            }

            cartCount.textContent = `${itemCount} ${itemCount === 1 ? 'item' : 'itens'}`;
            cartNavCount.textContent = String(itemCount);
            cartTotal.textContent = formatMoney(totalInCents);
            checkoutSubtotal.textContent = formatMoney(totalInCents);
            clearCartButton.disabled = itemCount === 0;
        }

        function showCustomerView() {
            adminArea.hidden = true;
            adminOpenButton.hidden = false;

            if (hasCustomerAccess) {
                pageContent.hidden = true;
                menuSection.hidden = false;
                menuNavLink.hidden = false;
                cartNavLink.hidden = false;
                accessNavLink.hidden = true;
                return;
            }

            pageContent.hidden = false;
            menuSection.hidden = true;
            menuNavLink.hidden = true;
            cartNavLink.hidden = true;
            accessNavLink.hidden = false;
        }

        renderCart();

        modeToggle.addEventListener('click', () => {
            isSignupMode = !isSignupMode;
            accessTitle.textContent = isSignupMode ? 'Criar uma conta' : 'Entrar no Bonjuar';
            accessCopy.textContent = isSignupMode
                ? 'Crie sua conta para continuar direto ao cardápio.'
                : 'Informe seu e-mail e sua senha para ir direto ao cardápio.';
            accessSubmit.textContent = isSignupMode ? 'Criar conta e continuar' : 'Entrar e ver cardápio';
            modePrompt.textContent = isSignupMode ? 'Já tem uma conta?' : 'Ainda não tem conta?';
            modeToggle.textContent = isSignupMode ? 'Entrar' : 'Criar conta';
            passwordHint.hidden = !isSignupMode;
            passwordInput.minLength = isSignupMode ? 8 : 0;
            passwordInput.autocomplete = isSignupMode ? 'new-password' : 'current-password';
            passwordInput.placeholder = isSignupMode ? 'Crie uma senha' : 'Digite sua senha';
        });

        passwordToggle.addEventListener('click', () => {
            const isPasswordHidden = passwordInput.type === 'password';
            passwordInput.type = isPasswordHidden ? 'text' : 'password';
            passwordToggle.textContent = isPasswordHidden ? 'Ocultar' : 'Mostrar';
            passwordToggle.setAttribute('aria-pressed', String(isPasswordHidden));
        });

        signupForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const email = document.getElementById('email').value.trim();
            customerEmail = email;
            hasCustomerAccess = true;
            document.getElementById('welcome-title').textContent = `Olá, ${email}!`;
            document.getElementById('welcome-copy').textContent = isSignupMode
                ? 'Cadastro demonstrativo concluído. Escolha os pratos e personalize seu pedido.'
                : 'Acesso demonstrativo concluído. Escolha os pratos e personalize seu pedido.';
            welcomePanel.hidden = false;
            pageContent.hidden = true;
            menuSection.hidden = false;
            menuNavLink.hidden = false;
            cartNavLink.hidden = false;
            accessNavLink.hidden = true;
            signupForm.reset();
            passwordInput.type = 'password';
            passwordToggle.textContent = 'Mostrar';
            passwordToggle.setAttribute('aria-pressed', 'false');
            menuSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        document.getElementById('change-account').addEventListener('click', () => {
            hasCustomerAccess = false;
            welcomePanel.hidden = true;
            showCustomerView();
            pageContent.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        adminOpenButton.addEventListener('click', () => {
            pageContent.hidden = true;
            menuSection.hidden = true;
            adminArea.hidden = false;
            adminLoginPanel.hidden = false;
            adminDashboard.hidden = true;
            adminError.hidden = true;
            adminPasswordInput.value = '';
            adminOpenButton.hidden = true;
            menuNavLink.hidden = true;
            cartNavLink.hidden = true;
            accessNavLink.hidden = true;
            adminArea.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        function closeAdminArea() {
            adminPasswordInput.value = '';
            showCustomerView();
            (hasCustomerAccess ? menuSection : pageContent).scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        document.getElementById('admin-back').addEventListener('click', closeAdminArea);
        document.getElementById('admin-logout').addEventListener('click', closeAdminArea);

        adminLoginForm.addEventListener('submit', (event) => {
            event.preventDefault();

            if (adminPasswordInput.value !== 'admin123') {
                adminError.hidden = false;
                adminPasswordInput.value = '';
                adminPasswordInput.focus();
                return;
            }

            adminError.hidden = true;
            adminPasswordInput.value = '';
            adminLoginPanel.hidden = true;
            adminDashboard.hidden = false;
            try {
                renderSavedOrders();
                adminOrdersError.hidden = true;
            } catch (error) {
                adminOrdersError.textContent = error.message;
                adminOrdersError.hidden = false;
            }
        });

        menuSection.addEventListener('click', (event) => {
            const button = event.target.closest('[data-add-to-cart]');
            if (!button) {
                return;
            }

            const name = button.dataset.name;
            const price = Number(button.dataset.price);
            const existingItem = cart.get(name);

            cart.set(name, {
                name,
                price,
                quantity: existingItem ? existingItem.quantity + 1 : 1
            });
            orderMessage.hidden = true;
            renderCart();
        });

        cartItemsList.addEventListener('click', (event) => {
            const button = event.target.closest('[data-cart-action]');
            if (!button) {
                return;
            }

            const item = cart.get(button.dataset.itemName);
            if (!item) {
                return;
            }

            if (button.dataset.cartAction === 'increase') {
                item.quantity += 1;
            } else if (button.dataset.cartAction === 'decrease' && item.quantity === 1) {
                cart.delete(item.name);
            } else if (button.dataset.cartAction === 'decrease') {
                item.quantity -= 1;
            }

            orderMessage.hidden = true;
            renderCart();
        });

        clearCartButton.addEventListener('click', () => {
            cart.clear();
            orderMessage.hidden = true;
            renderCart();
        });

        deliveryFieldset.addEventListener('change', () => {
            const fulfillment = new FormData(orderForm).get('fulfillment');
            const needsDeliveryAddress = fulfillment === 'courier';
            deliveryAddress.hidden = !needsDeliveryAddress;
            deliveryAddressInput.disabled = !needsDeliveryAddress;
            deliveryAddressInput.required = needsDeliveryAddress;
            deliveryReferenceInput.disabled = !needsDeliveryAddress;
        });

        paymentFieldset.addEventListener('change', () => {
            const paymentMethod = new FormData(orderForm).get('paymentMethod');
            pixPaymentInfo.hidden = paymentMethod !== 'pix';
            cardPaymentInfo.hidden = paymentMethod !== 'card';
            cashPaymentInfo.hidden = paymentMethod !== 'cash';
            cashChangeInput.disabled = paymentMethod !== 'cash';
            if (paymentMethod !== 'cash') {
                cashChangeInput.value = '';
            }
            orderMessage.hidden = true;
        });

        checkoutBack.addEventListener('click', () => {
            checkoutPanel.hidden = true;
            deliveryFieldset.disabled = true;
            paymentFieldset.disabled = true;
            deliveryFieldset.querySelectorAll('input[type="radio"]').forEach((input) => {
                input.checked = false;
            });
            paymentFieldset.querySelectorAll('input[type="radio"]').forEach((input) => {
                input.checked = false;
            });
            deliveryAddress.hidden = true;
            deliveryAddressInput.disabled = true;
            deliveryAddressInput.required = false;
            deliveryAddressInput.value = '';
            deliveryReferenceInput.disabled = true;
            deliveryReferenceInput.value = '';
            pixPaymentInfo.hidden = true;
            cardPaymentInfo.hidden = true;
            cashPaymentInfo.hidden = true;
            cashChangeInput.disabled = true;
            cashChangeInput.value = '';
            checkoutSubmit.textContent = 'Continuar para pagamento';
            checkoutBack.hidden = true;
            orderMessage.hidden = true;
            document.getElementById('carrinho').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        orderForm.addEventListener('submit', (event) => {
            event.preventDefault();

            const formData = new FormData(orderForm);
            const items = Array.from(cart.values());
            if (items.length === 0) {
                orderMessage.textContent = 'Adicione pelo menos um item ao carrinho para continuar.';
                orderMessage.hidden = false;
                return;
            }

            const totalInCents = items.reduce((total, item) => total + item.price * item.quantity, 0);
            if (checkoutPanel.hidden) {
                checkoutPanel.hidden = false;
                deliveryFieldset.disabled = false;
                paymentFieldset.disabled = false;
                checkoutSubtotal.textContent = formatMoney(totalInCents);
                checkoutSubmit.textContent = 'Confirmar pedido';
                checkoutBack.hidden = false;
                orderMessage.hidden = true;
                checkoutPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                return;
            }

            const removals = formData.getAll('remove');
            const otherRemoval = String(formData.get('other-removal') || '').trim();
            if (otherRemoval) {
                removals.push(otherRemoval);
            }

            const fulfillment = formData.get('fulfillment');
            const paymentMethod = formData.get('paymentMethod');
            const deliveryAddressValue = String(formData.get('deliveryAddress') || '').trim();
            const deliveryReferenceValue = String(formData.get('deliveryReference') || '').trim();
            const rating = formData.get('rating');
            const comment = String(formData.get('comment') || '').trim();
            const order = {
                id: `${Date.now().toString(36).toUpperCase()}-${Math.random().toString(36).slice(2, 7).toUpperCase()}`,
                createdAt: new Date().toISOString(),
                customerEmail,
                items: items.map((item) => ({
                    name: item.name,
                    price: item.price,
                    quantity: item.quantity
                })),
                totalInCents,
                fulfillment,
                deliveryAddress: fulfillment === 'courier' ? deliveryAddressValue : '',
                deliveryReference: fulfillment === 'courier' ? deliveryReferenceValue : '',
                paymentMethod,
                cashChange: paymentMethod === 'cash' ? String(formData.get('cashChange') || '').trim() : '',
                rating: rating ? String(rating) : '',
                removals: removals.map(String),
                comment
            };

            try {
                saveOrder(order);
            } catch (error) {
                orderMessage.textContent = error.message;
                orderMessage.hidden = false;
                return;
            }

            cart.clear();
            renderCart();
            orderForm.reset();
            checkoutPanel.hidden = true;
            deliveryFieldset.disabled = true;
            paymentFieldset.disabled = true;
            deliveryAddress.hidden = true;
            deliveryAddressInput.disabled = true;
            deliveryAddressInput.required = false;
            deliveryReferenceInput.disabled = true;
            pixPaymentInfo.hidden = true;
            cardPaymentInfo.hidden = true;
            cashPaymentInfo.hidden = true;
            cashChangeInput.disabled = true;
            checkoutSubmit.textContent = 'Continuar para pagamento';
            checkoutBack.hidden = true;
            orderMessage.textContent = `Pedido #${order.id} salvo neste navegador. Não foi enviado ao restaurante e nenhum pagamento foi processado.`;
            orderMessage.hidden = false;
        });
    </script>
</body>

</html>
