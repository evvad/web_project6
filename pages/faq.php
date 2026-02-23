<?php
require_once 'faq_item.php';
require_once 'post.php';

$post = Post::getInstance();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $raw_q = $post->user_question;

    if ($raw_q) {
        $question = (string)$raw_q;

        if (!isset($_SESSION['user_questions'])) {
            $_SESSION['user_questions'] = [];
        }
        $_SESSION['user_questions'][] = htmlspecialchars($question);
    }
}

// Збереження часу візиту
$visit_time = $_COOKIE['last_faq_visit'] ?? "Це ваш перший візит";


$faq_list = [
    new FaqItem(
        "Який асортимент товарів для рукоділля пропонує ТМ Кольорова?",
        "На нашому сайті ви знайдете понад 2000 кольорів чеського бісеру Preciosa, муліне
        DMC, заготовки під вишивку одягу, термоналіпки, п’яльця, пряжу та багато інших
        аксесуарів для рукоділля."
    ),
    new FaqItem(
        "Чи весь бісер на ТМ Кольорова є оригінальним чеським Preciosa?",
        "Так, ми пропонуємо лише оригінальний чеський бісер Preciosa."
    ),
    new FaqItem(
        "Чи є мінімальна сума замовлення?",
        "Ні, мінімальної суми замовлення немає."
    ),
    new FaqItem(
        "Чи здійснюється доставка за кордон?",
        "Так, ми доставляємо товари для рукоділля не лише по Україні, але й за кордон.
        Міжнародна доставка здійснюється через перевірені поштові служби, а вартість та
        терміни залежать від країни отримувача."
    ),
    new FaqItem(
        "Скільки часу займає відправка замовлення?",
        "Ми завжди намагаємось відправляти замовлення якнайшвидше, щоб ви могли отримати свої
        товари без зайвого очікування. Зазвичай замовлення передаємо на пошту в день оплати
        або протягом 1–2 робочих днів - це наш стандарт, якого ми дотримуємось."
    ),
    new FaqItem(
        "Чи можна купити матеріали для рукоділля оптом?",
        "Так, Kolorova пропонує вигідні оптові умови для магазинів та майстрів рукоділля. Для
        отримання детальної інформації звертайтесь до нашого менеджера за телефоном +38 097 867-31-15."
    ),
    new FaqItem(
        "Який ваш робочий графік?",
        "Ми приймаємо замовлення на сайті цілодобово. Обробка та консультації менеджерів
        здійснюються з 8:30 до 17:00 з понеділка по п'ятницю. Субота та неділя — вихідні дні."
    ),
];
?>

<main>
    <section class="hero hero_size_small hero_centered_verticaly">
        <div class="hero__content container">
            <h1 class="hero__title hero__title_left hero__title_white">FAQ</h1>
        </div>

        <img class="hero__image" src="image/Pages-header.png" alt="background">
    </section>

    <section class="faq">
        <div class="container section_column">
            <header class="section-header">
                <h2 class="section-header__title section-header__title_left">Часті запитання</h2>
            </header>

            <div class="faq__list">
                <?php
                foreach ($faq_list as $faq_item) {
                    echo $faq_item->displayHtml();
                }
                ?>
            </div>
        </div>
    </section>

    <section class="container section_column">
        <p>Час вашого попереднього перегляду цієї сторінки: <?= $visit_time ?></p>

        <div class="faq-form">
            <h2 class="section-header__title section-header__title_left">Маєте запитання?</h2>
            <form action="" method="POST" style="display: flex; flex-direction: column; gap: 4px">
                <input type="text" name="user_question" placeholder="Ваше запитання...">
                <button type="submit" class="button button_primary">Відправити</button>
            </form>
        </div>

        <?php if (!empty($_SESSION['user_questions'])): ?>
            <div class="faq__history">
                <h4>Ваші запитання у поточній сесії:</h4>
                <ul">
                    <?php foreach ($_SESSION['user_questions'] as $q): ?>
                        <li><?= $q ?></li>
                    <?php endforeach; ?>
                    </ul>
            </div>
        <?php endif; ?>

        <?php
        $exemple_string = "Доставка,Товари,Оплата";
        $exemple_array = explode(",", $exemple_string);
        $new_string = implode(" | ", $exemple_array);

        echo $new_string;
        ?>
    </section>
</main>