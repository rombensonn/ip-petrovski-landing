<?php
declare(strict_types=1);

session_start();

$business = [
    'name' => 'ИП Петровски',
    'category' => 'автосервис и автотехцентр',
    'phone' => '+7 (906) 770-66-61',
    'phone_href' => '+79067706661',
    'address' => 'Московская область, городской округ Солнечногорск, рабочий посёлок Менделеево, Льяловское шоссе, 2',
    'short_address' => 'Льяловское ш., 2, рабочий посёлок Менделеево',
    'hours' => 'Ежедневно с 09:00 до 20:00',
    'rating' => '4,6',
    'ratings_count' => '31 оценка',
    'reviews_count' => '21 отзыв',
    'map_url' => 'https://yandex.ru/maps/org/ip_petrovski/56131942728/',
    'route_url' => 'https://yandex.ru/maps/org/ip_petrovski/56131942728/?ll=37.221927%2C56.027937&z=17',
];

$services = [
    [
        'title' => 'Выездной шиномонтаж',
        'tag' => 'от 3500 ₽ по карточке',
        'lead' => 'Мобильная помощь, когда колесо подвело в дороге, у дома, на работе или перед срочной поездкой.',
        'situations' => ['прокол или спущенное колесо', 'сезонная переобувка без поездки в сервис', 'нужно быстро вернуть машину на ход'],
        'why' => 'В карточке отдельно указана услуга выездного шиномонтажа, а отзывы отмечают оперативность мастеров. Выезд согласуется по телефону: адрес, расстояние, комплект работ и итоговая стоимость.',
    ],
    [
        'title' => 'Компьютерная диагностика',
        'tag' => 'по симптомам',
        'lead' => 'Помогает понять причину ошибки, нестабильной работы двигателя, потери тяги или странного поведения автомобиля.',
        'situations' => ['горит Check Engine', 'машина дергается или плохо заводится', 'нужно проверить авто после покупки или перед поездкой'],
        'why' => 'Сначала ищем причину, затем согласуем ремонт. Такой подход снижает риск менять исправные детали и помогает заранее понять бюджет.',
    ],
    [
        'title' => 'Базовое ТО, масло, фильтры и ГРМ',
        'tag' => 'плановое обслуживание',
        'lead' => 'Регулярное обслуживание для легковых, импортных, отечественных и коммерческих автомобилей.',
        'situations' => ['подошел пробег по ТО', 'нужно заменить масло и расходники', 'пора менять ремень или комплект ГРМ'],
        'why' => 'В карточке отмечены базовое обслуживание, замена масла, полное сервисное обслуживание и замена ГРМ. Запчасти можно подобрать и заказать под задачу.',
    ],
    [
        'title' => 'Ходовая, тормоза и сцепление',
        'tag' => 'безопасность',
        'lead' => 'Ремонт узлов, которые напрямую влияют на управляемость, тормозной путь и комфорт в движении.',
        'situations' => ['стук на неровностях', 'вибрация на скорости', 'скрип или провал педали тормоза', 'сцепление буксует или плохо включаются передачи'],
        'why' => 'Мастера объясняют, показывают найденную проблему и не запускают лишние работы без согласования. Это особенно важно для ремонта по безопасности.',
    ],
    [
        'title' => 'Двигатель, КПП и АКПП',
        'tag' => 'сложный ремонт',
        'lead' => 'Работы по двигателю, механической коробке, автоматической трансмиссии и связанным системам.',
        'situations' => ['течь масла или антифриза', 'перегрев', 'пинки АКПП', 'шум или затрудненное переключение передач'],
        'why' => 'По отзывам клиенты ценят консультацию и подбор запчастей. Диагностика помогает разделить срочные работы и то, что можно запланировать.',
    ],
    [
        'title' => 'Инжектор, форсунки, выхлоп и катализатор',
        'tag' => 'тяга и расход',
        'lead' => 'Обслуживание систем, которые влияют на расход топлива, тягу, звук и экологичность выхлопа.',
        'situations' => ['плавают обороты', 'вырос расход топлива', 'появился запах или шум выхлопа', 'подозрение на катализатор'],
        'why' => 'В перечне работ указаны чистка форсунок, промывка инжектора, ремонт выхлопной системы и удаление катализаторов. Начинаем с симптомов и проверки.',
    ],
    [
        'title' => 'Автокондиционер',
        'tag' => 'комфорт летом',
        'lead' => 'Заправка и ремонт кондиционера, когда салон плохо охлаждается или система перестала включаться.',
        'situations' => ['кондиционер дует теплым', 'после зимы система работает слабее', 'есть шум, запах или подозрение на утечку'],
        'why' => 'Услуга указана в карточке среди видов работ. Можно совместить проверку кондиционера с плановым ТО или диагностикой перед сезоном.',
    ],
    [
        'title' => 'Фаркоп, парктроник и сварочные работы',
        'tag' => 'доработки',
        'lead' => 'Установка полезного оборудования и работы по металлу, когда автомобилю нужна практичная доработка.',
        'situations' => ['нужен фаркоп для прицепа', 'хочется упростить парковку', 'требуется сварка или восстановление креплений'],
        'why' => 'В особенностях карточки указаны установка фаркопа, установка парктроника и сварочные работы. Перед началом согласуются объем и комплектующие.',
    ],
];

$reviews = [
    [
        'name' => 'Мария',
        'text' => 'Все объяснят, расскажут, покажут. Делают хорошо и оперативно. Обслуживаюсь у них уже 3 года.',
    ],
    [
        'name' => 'Александр',
        'text' => 'Профессиональный подбор запчастей. Качественный ремонт. Профессиональная консультация.',
    ],
    [
        'name' => 'Клиент сервиса',
        'text' => 'Нашли все проблемы и всё устранили. Ребята работают быстро, к качеству вопросов нет.',
    ],
];

$faqs = [
    [
        'question' => 'Можно ли приехать без записи?',
        'answer' => 'Лучше предварительно позвонить: мастер подскажет ближайшее окно и сразу уточнит симптом, марку авто и нужные запчасти.',
    ],
    [
        'question' => 'Сколько стоит выездной шиномонтаж?',
        'answer' => 'В карточке Яндекс Карт указана цена от 3500 ₽. Итог зависит от расстояния до автомобиля и объёма работ, поэтому стоимость подтверждается по телефону.',
    ],
    [
        'question' => 'Можно ли заказать запчасти через сервис?',
        'answer' => 'Да, в карточке указаны запчасти и комплектующие под заказ. После диагностики мастер поможет подобрать подходящие детали.',
    ],
    [
        'question' => 'Какие автомобили принимаете?',
        'answer' => 'Легковые, импортные, отечественные и коммерческие автомобили, включая европейские, японские, корейские и китайские марки.',
    ],
];

$errors = [];
$success = false;
$old = ['name' => '', 'phone' => '', 'service' => '', 'message' => '', 'privacy' => ''];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim((string)($_POST['name'] ?? ''));
    $old['phone'] = trim((string)($_POST['phone'] ?? ''));
    $old['service'] = trim((string)($_POST['service'] ?? ''));
    $old['message'] = trim((string)($_POST['message'] ?? ''));
    $old['privacy'] = (string)($_POST['privacy'] ?? '');
    $csrf = (string)($_POST['csrf'] ?? '');

    if (!hash_equals($_SESSION['csrf'], $csrf)) {
        $errors[] = 'Обновите страницу и отправьте заявку ещё раз.';
    }

    if (mb_strlen($old['name']) < 2) {
        $errors[] = 'Укажите имя, чтобы мастер понял, как к вам обращаться.';
    }

    if (!preg_match('/^[0-9+()\\-\\s]{7,24}$/u', $old['phone'])) {
        $errors[] = 'Укажите телефон в корректном формате.';
    }

    if ($old['privacy'] !== '1') {
        $errors[] = 'Подтвердите согласие на обработку заявки.';
    }

    if (!$errors) {
        $lead = [
            date('c'),
            $old['name'],
            $old['phone'],
            $old['service'],
            preg_replace('/\s+/u', ' ', $old['message']),
            $_SERVER['REMOTE_ADDR'] ?? '',
        ];

        $storageDir = __DIR__ . '/storage';
        if (!is_dir($storageDir)) {
            mkdir($storageDir, 0775, true);
        }

        $file = fopen($storageDir . '/leads.csv', 'ab');
        if ($file) {
            fputcsv($file, $lead, ';', '"', '');
            fclose($file);
        }

        $to = getenv('LEADS_EMAIL') ?: '';
        if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $subject = 'Заявка с сайта ИП Петровски';
            $body = "Имя: {$old['name']}\nТелефон: {$old['phone']}\nУслуга: {$old['service']}\nКомментарий: {$old['message']}\n";
            @mail($to, $subject, $body, "Content-Type: text/plain; charset=UTF-8\r\n");
        }

        $success = true;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        $old = ['name' => '', 'phone' => '', 'service' => '', 'message' => '', 'privacy' => ''];
    }
}

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$baseUrl = $scheme . '://' . $host;
$currentUrl = $baseUrl . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'AutoRepair',
    'name' => $business['name'],
    'description' => 'Автосервис и автотехцентр в Менделеево: диагностика, ТО, шиномонтаж, ремонт ходовой, тормозов, двигателя, КПП, кондиционеров и выездной шиномонтаж.',
    'telephone' => $business['phone'],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => 'Льяловское шоссе, 2',
        'addressLocality' => 'рабочий посёлок Менделеево',
        'addressRegion' => 'Московская область',
        'addressCountry' => 'RU',
    ],
    'openingHoursSpecification' => [[
        '@type' => 'OpeningHoursSpecification',
        'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'],
        'opens' => '09:00',
        'closes' => '20:00',
    ]],
    'aggregateRating' => [
        '@type' => 'AggregateRating',
        'ratingValue' => '4.6',
        'ratingCount' => '31',
        'reviewCount' => '21',
    ],
    'image' => $baseUrl . '/images/service-hero.webp',
    'url' => $currentUrl,
];
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ИП Петровски - автосервис в Менделеево, шиномонтаж и ремонт авто</title>
    <meta name="description" content="Автосервис ИП Петровски на Льяловском шоссе, 2: диагностика, ТО, ремонт ходовой, тормозов, двигателя, КПП, кондиционеров и выездной шиномонтаж. Ежедневно 09:00-20:00.">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= e($currentUrl) ?>">
    <meta property="og:type" content="website">
    <meta property="og:title" content="ИП Петровски - автосервис и выездной шиномонтаж">
    <meta property="og:description" content="Автосервис в Менделеево с рейтингом 4,6: диагностика, ТО, ремонт и шиномонтаж.">
    <meta property="og:image" content="<?= e($baseUrl) ?>/images/service-hero.webp">
    <meta property="og:url" content="<?= e($currentUrl) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;650;700;800;900&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="./images/service-hero.webp">
    <link rel="stylesheet" href="./css/styles.css">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body>
    <header class="site-header" data-header>
        <a class="brand" href="#top" aria-label="ИП Петровски, к началу страницы">
            <span class="brand-mark">IP</span>
            <span>
                <strong>ИП Петровски</strong>
                <small>Автосервис в Менделеево</small>
            </span>
        </a>
        <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="main-nav">
            <span></span><span></span><span></span>
        </button>
        <nav class="main-nav" id="main-nav" data-nav>
            <a href="#services">Услуги</a>
            <a href="#process">Процесс</a>
            <a href="#reviews">Отзывы</a>
            <a href="#lead-form">Запись</a>
            <a href="#contacts">Контакты</a>
        </nav>
        <a class="header-call" href="tel:<?= e($business['phone_href']) ?>">Позвонить</a>
    </header>

    <main id="top">
        <section class="hero">
            <div class="hero-bg" aria-hidden="true">
                <img src="./images/service-hero.webp" alt="" width="1280" height="960">
            </div>
            <div class="container hero-shell">
                <p class="eyebrow">Автосервис, диагностика и выездной шиномонтаж</p>
                <h1>Запишите автомобиль на понятный ремонт без лишних работ</h1>
                <p class="hero-text">ИП Петровски в Менделеево: ТО, диагностика, ходовая, тормоза, двигатель, КПП, кондиционер, шиномонтаж и помощь на выезде.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="tel:<?= e($business['phone_href']) ?>">Позвонить мастеру</a>
                    <a class="button button-secondary" href="#lead-form">Записаться онлайн</a>
                </div>

                <div class="hero-board" aria-label="Карточка диагностики и записи">
                    <div class="board-toolbar">
                        <span></span><span></span><span></span>
                        <strong>Диагностическая карта</strong>
                        <em>Открыто до 20:00</em>
                    </div>
                    <div class="board-grid">
                        <article class="board-summary">
                            <span class="status-dot"></span>
                            <p>Сегодня можно согласовать диагностику, ремонт или выезд</p>
                            <strong><?= e($business['phone']) ?></strong>
                        </article>
                        <article class="board-metric">
                            <small>Рейтинг</small>
                            <strong><?= e($business['rating']) ?></strong>
                            <span><?= e($business['reviews_count']) ?> на Яндекс Картах</span>
                        </article>
                        <article class="board-metric">
                            <small>График</small>
                            <strong>09:00-20:00</strong>
                            <span>каждый день</span>
                        </article>
                    </div>
                    <div class="service-table" aria-label="Популярные задачи">
                        <div><span>Выездной шиномонтаж</span><b>от 3500 ₽</b><i>выезд</i></div>
                        <div><span>Компьютерная диагностика</span><b>по симптомам</b><i>проверка</i></div>
                        <div><span>ТО, масло, фильтры</span><b>по пробегу</b><i>сервис</i></div>
                        <div><span>Ходовая и тормоза</span><b>согласуем</b><i>ремонт</i></div>
                    </div>
                    <div class="board-footer">
                        <span><?= e($business['short_address']) ?></span>
                        <a href="<?= e($business['route_url']) ?>" target="_blank" rel="noopener">Маршрут</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="services-section" id="services" aria-labelledby="services-title">
            <div class="container">
                <div class="section-intro">
                    <p class="eyebrow">Услуги автосервиса</p>
                    <h2 id="services-title">Выберите задачу, с которой приехать или вызвать мастера</h2>
                    <p>Второй блок сразу отвечает на главный вопрос клиента: что делаем, когда это нужно и почему здесь удобно.</p>
                </div>
                <div class="service-grid">
                    <?php foreach ($services as $index => $service): ?>
                        <article class="service-card">
                            <div class="service-top">
                                <span class="service-icon"><?= str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                                <span class="service-tag"><?= e($service['tag']) ?></span>
                            </div>
                            <h3><?= e($service['title']) ?></h3>
                            <p class="service-lead"><?= e($service['lead']) ?></p>
                            <div class="service-detail">
                                <strong>Когда обращаться</strong>
                                <ul>
                                    <?php foreach ($service['situations'] as $situation): ?>
                                        <li><?= e($situation) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="service-detail">
                                <strong>Почему у нас</strong>
                                <p><?= e($service['why']) ?></p>
                            </div>
                            <a class="service-link" href="#lead-form" data-service="<?= e($service['title']) ?>">Записаться</a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="stats-section" aria-label="Ключевые показатели">
            <div class="container stats-grid">
                <div><strong><?= e($business['rating']) ?></strong><span>рейтинг</span></div>
                <div><strong>31</strong><span>оценка</span></div>
                <div><strong>25</strong><span>фото в карточке</span></div>
                <div><strong>7/7</strong><span>работаем ежедневно</span></div>
            </div>
        </section>

        <section class="process-section" id="process" aria-labelledby="process-title">
            <div class="container">
                <div class="section-intro">
                    <p class="eyebrow">Как всё проходит</p>
                    <h2 id="process-title">От симптома до готового автомобиля в три понятных шага</h2>
                    <p>Визуально это похоже на продуктовый walkthrough из референса, но вместо invoice-flow здесь рабочий сценарий автосервиса.</p>
                </div>
                <div class="walkthrough">
                    <article class="walk-card">
                        <div class="mini-window">
                            <span>01</span>
                            <strong>Звонок или заявка</strong>
                            <p>Марка авто, симптом, срочность, удобное время.</p>
                        </div>
                        <h3>Фиксируем задачу</h3>
                        <p>Мастер сразу подсказывает: нужен выезд, диагностика или запись в сервис.</p>
                    </article>
                    <article class="walk-card featured">
                        <div class="mini-window diagnostic">
                            <span>02</span>
                            <strong>Диагностика</strong>
                            <div class="mini-check"><b></b><em>причина найдена</em></div>
                            <div class="mini-check muted"><b></b><em>стоимость согласована</em></div>
                        </div>
                        <h3>Объясняем и согласуем</h3>
                        <p>Показываем проблему, обсуждаем запчасти и не запускаем лишние работы без подтверждения.</p>
                    </article>
                    <article class="walk-card">
                        <div class="mini-window">
                            <span>03</span>
                            <strong>Ремонт и выдача</strong>
                            <p>Проверка результата, оплата удобным способом, рекомендации по дальнейшему обслуживанию.</p>
                        </div>
                        <h3>Отдаём машину</h3>
                        <p>Вы понимаете, что сделано, почему это было нужно и когда возвращаться на обслуживание.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="why-section" id="why" aria-labelledby="why-title">
            <div class="container split">
                <div class="photo-stack">
                    <img src="./images/service-detail-4.webp" alt="Автомобиль на обслуживании у автосервиса ИП Петровски" width="1280" height="960" loading="lazy">
                    <img src="./images/service-detail-2.webp" alt="Шиномонтаж и работа с колесом автомобиля" width="1280" height="960" loading="lazy">
                </div>
                <div class="split-copy">
                    <p class="eyebrow">Почему выбирают</p>
                    <h2 id="why-title">Сервис без витринного глянца, зато с объяснением и делом</h2>
                    <div class="reason-list">
                        <article>
                            <span>01</span>
                            <h3>Покажем и объясним</h3>
                            <p>Клиенты отмечают, что мастера рассказывают варианты и показывают, что именно требует ремонта.</p>
                        </article>
                        <article>
                            <span>02</span>
                            <h3>Подберём запчасти</h3>
                            <p>Комплектующие можно заказать под задачу после диагностики и согласования.</p>
                        </article>
                        <article>
                            <span>03</span>
                            <h3>Разные автомобили</h3>
                            <p>Работаем с легковыми, импортными, отечественными и коммерческими автомобилями.</p>
                        </article>
                        <article>
                            <span>04</span>
                            <h3>Согласуем до ремонта</h3>
                            <p>Сначала симптом и проверка, затем план работ, стоимость и сроки.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="gallery-section" aria-label="Фото автосервиса и работ">
            <div class="container">
                <div class="section-intro compact">
                    <p class="eyebrow">Фото и фактура</p>
                    <h2>Реальные кадры вместо абстрактных стоков</h2>
                </div>
                <div class="gallery-grid">
                    <img src="./images/service-detail-1.webp" alt="Рабочий процесс автосервиса" width="500" height="500" loading="lazy">
                    <img src="./images/service-detail-3.webp" alt="Автомобильное обслуживание крупным планом" width="960" height="1280" loading="lazy">
                    <img src="./images/service-detail-5.webp" alt="Деталь автомобиля во время ремонта" width="960" height="1280" loading="lazy">
                    <article class="gallery-card">
                        <p class="eyebrow">Яндекс Карты</p>
                        <h3>Фото, отзывы и маршрут доступны в карточке</h3>
                        <p>Перед визитом можно посмотреть место, построить маршрут и уточнить актуальную загрузку по телефону.</p>
                        <a class="button button-secondary" href="<?= e($business['map_url']) ?>" target="_blank" rel="noopener">Открыть карточку</a>
                    </article>
                </div>
            </div>
        </section>

        <section class="reviews-section" id="reviews" aria-labelledby="reviews-title">
            <div class="container">
                <div class="section-intro">
                    <p class="eyebrow">Отзывы клиентов</p>
                    <h2 id="reviews-title">Возвращаются за понятным ремонтом и консультацией</h2>
                    <p>Фрагменты отзывов взяты из открытой карточки Яндекс Карт. Полные отзывы доступны в карточке организации.</p>
                </div>
                <div class="review-grid">
                    <?php foreach ($reviews as $review): ?>
                        <blockquote class="review-card">
                            <p>“<?= e($review['text']) ?>”</p>
                            <footer><?= e($review['name']) ?>, Яндекс Карты</footer>
                        </blockquote>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="faq-section" aria-labelledby="faq-title">
            <div class="container faq-grid">
                <div>
                    <p class="eyebrow">FAQ</p>
                    <h2 id="faq-title">Частые вопросы перед записью</h2>
                </div>
                <div class="faq-list">
                    <?php foreach ($faqs as $index => $faq): ?>
                        <details class="faq-item" <?= $index === 0 ? 'open' : '' ?>>
                            <summary><?= e($faq['question']) ?></summary>
                            <p><?= e($faq['answer']) ?></p>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <section class="lead-section" id="lead-form" aria-labelledby="lead-title">
            <div class="lead-bg" aria-hidden="true">
                <img src="./images/service-detail-4.webp" alt="" width="1280" height="960" loading="lazy">
            </div>
            <div class="container lead-grid">
                <div class="lead-copy">
                    <p class="eyebrow">Запись</p>
                    <h2 id="lead-title">Расскажите, что происходит с автомобилем</h2>
                    <p>Мастер перезвонит, уточнит симптомы и предложит следующий шаг: диагностику, выездной шиномонтаж или запись в сервис.</p>
                    <div class="contact-stack">
                        <a href="tel:<?= e($business['phone_href']) ?>"><?= e($business['phone']) ?></a>
                        <span><?= e($business['hours']) ?></span>
                        <span><?= e($business['short_address']) ?></span>
                    </div>
                </div>
                <form class="lead-form" action="#lead-form" method="post" novalidate>
                    <?php if ($success): ?>
                        <div class="form-status success" role="status">Заявка сохранена. Мастер свяжется с вами по указанному номеру.</div>
                    <?php endif; ?>
                    <?php if ($errors): ?>
                        <div class="form-status error" role="alert">
                            <?php foreach ($errors as $error): ?>
                                <p><?= e($error) ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
                    <label>
                        <span>Имя</span>
                        <input type="text" name="name" autocomplete="name" value="<?= e($old['name']) ?>" required>
                    </label>
                    <label>
                        <span>Телефон</span>
                        <input type="tel" name="phone" autocomplete="tel" inputmode="tel" value="<?= e($old['phone']) ?>" required>
                    </label>
                    <label>
                        <span>Что нужно сделать</span>
                        <select name="service" data-service-select>
                            <option value="">Выберите услугу</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?= e($service['title']) ?>" <?= $old['service'] === $service['title'] ? 'selected' : '' ?>><?= e($service['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <label>
                        <span>Комментарий</span>
                        <textarea name="message" rows="4" placeholder="Марка авто, симптом, когда удобно приехать"><?= e($old['message']) ?></textarea>
                    </label>
                    <label class="checkbox">
                        <input type="checkbox" name="privacy" value="1" <?= $old['privacy'] === '1' ? 'checked' : '' ?> required>
                        <span>Согласен на обработку данных для обратного звонка</span>
                    </label>
                    <button class="button button-primary button-full" type="submit">Отправить заявку</button>
                </form>
            </div>
        </section>

        <section class="contacts-section" id="contacts" aria-labelledby="contacts-title">
            <div class="container contacts-grid">
                <div class="contacts-copy">
                    <p class="eyebrow">Контакты</p>
                    <h2 id="contacts-title">ИП Петровски на Льяловском шоссе</h2>
                    <dl class="contacts-list">
                        <div>
                            <dt>Телефон</dt>
                            <dd><a href="tel:<?= e($business['phone_href']) ?>"><?= e($business['phone']) ?></a></dd>
                        </div>
                        <div>
                            <dt>Адрес</dt>
                            <dd><?= e($business['address']) ?></dd>
                        </div>
                        <div>
                            <dt>График</dt>
                            <dd><?= e($business['hours']) ?></dd>
                        </div>
                        <div>
                            <dt>Оплата</dt>
                            <dd>Наличными, картой, безналично, СБП, постоплата</dd>
                        </div>
                    </dl>
                    <div class="hero-actions">
                        <a class="button button-primary" href="tel:<?= e($business['phone_href']) ?>">Позвонить</a>
                        <a class="button button-secondary" href="<?= e($business['route_url']) ?>" target="_blank" rel="noopener">Построить маршрут</a>
                    </div>
                </div>
                <div class="map-card">
                    <iframe title="Карта проезда к ИП Петровски" src="https://yandex.ru/map-widget/v1/?ll=37.221927%2C56.027937&mode=search&oid=56131942728&ol=biz&z=17" loading="lazy"></iframe>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <a class="footer-brand" href="#top">ИП Петровски</a>
            <p>© <?= date('Y') ?> Автосервис и выездной шиномонтаж.</p>
            <a href="<?= e($business['map_url']) ?>" target="_blank" rel="noopener">Данные сверены с Яндекс Картами</a>
        </div>
    </footer>

    <script src="./js/site.js" defer></script>
</body>
</html>
