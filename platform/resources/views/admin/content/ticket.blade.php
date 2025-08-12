<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;700&display=swap" rel="stylesheet">
    <title>Document</title>
    <style>
        * {
            font-family: 'Manrope', sans-serif;
            max-width: 1024px;
        }
        p {
            font-size: 16px;

        }
        .bold {
            font-weight: 700;
        }
        .size {
            font-size: 18px;
        }
        .qr img {
            width: 200px;
            height: 200px;
        }
    </style>
</head>

<body>
  <h1>DevOpsDays '25</h1>
  <h2>Масштабная конференция, объединяющая IT-сообщество
    Казахстана</h2>
<div class="qr">
  <img src="{{ public_path('storage/'.$name) }}" alt="" title="" />
</div>
<h3>Предъявите QR-код на входе.</h3>
<p><span class="bold">Дата:</span> 24 октября</p>
<p><span class="bold">Место:</span> Алматы, Farabi Hub</p>
<p><span class="bold">Стоимость билета:</span>  15,000 тенге</p>
<p class="bold size">Правила использования билета:</p>
<ul>
    <li>Вход на мероприятие по билету возможен только одному человеку.</li>
    <li>Не допускайте копирования электронного билета.</li>
    <li>В случае обнаружения дубликатов при проверке QR-кода, билеты будут
        аннулированы.</li>
    <li>При посещении мероприятия организатор вправе попросить предъявить документ,
        удостоверяющий личность.
        </li>
</ul>
<p class="bold size">Правила возврата билета:</p>
<ul>
    <li>За возвратом билетов обращаться: <a href="mailto:almaty@devopsdays.org">almaty@devopsdays.org</a></li>
    <li>Заявления на возврат, направленные после 24 октября 2025 года, не
        рассматриваются, и возврат денежных средств не производится.
        </li>
    <li>Возврат билета осуществляется при наличии электронного
        билета и копии удостоверения личности.</li>

</ul>
<p>Есть вопросы, пишите на <a href="mailto:almaty@devopsdays.org">almaty@devopsdays.org</a></p>
</body>
</html>
