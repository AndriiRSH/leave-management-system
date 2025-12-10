<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Відпустку відхилено</title>
</head>
<body style="font-family: 'Segoe UI', Arial, sans-serif; font-size: 16px; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f9fafb;">

<div style="max-width: 640px; margin: 30px auto; background-color: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden;">
    <div style="background-color: #b91c1c; color: #fff; padding: 20px 30px;">
        <h1 style="margin: 0; font-size: 22px;">❌ Відпустку відхилено</h1>
    </div>

    <div style="padding: 25px 30px;">
        <p>Шановний(а) <strong>{{ $mailData['employee_name'] }}</strong>,</p>

        <p>Ваш запит на відпустку було <strong>відхилено</strong>. Деталі заявки наведено нижче:</p>

        <table cellpadding="8" cellspacing="0" border="0" style="border-collapse: collapse; width: 100%; margin-top: 15px;">
            <tr style="background-color: #f3f4f6;">
                <td style="border: 1px solid #d1d5db; font-weight: 600; width: 40%;">Тип відпустки</td>
                <td style="border: 1px solid #d1d5db;">{{ $mailData['leave_type'] }}</td>
            </tr>
            <tr>
                <td style="border: 1px solid #d1d5db; font-weight: 600;">Період</td>
                <td style="border: 1px solid #d1d5db;">з {{ $mailData['leave_from'] }} по {{ $mailData['leave_to'] }}</td>
            </tr>
            <tr style="background-color: #f3f4f6;">
                <td style="border: 1px solid #d1d5db; font-weight: 600;">Причина</td>
                <td style="border: 1px solid #d1d5db;">{{ $mailData['reason'] }}</td>
            </tr>
        </table>

        <p style="margin-top: 20px;">Якщо ви вважаєте, що сталася помилка, або маєте додаткові документи для підтвердження — будь ласка, зверніться до адміністратора або подайте нову заявку.</p>

        <p style="margin-top: 30px; color: #6b7280; font-size: 15px;">
            З повагою,<br>
            <strong>Система обліку відпусток</strong><br>
            Кафедра прикладної математики, ЧНУ ім. Ю. Федьковича
        </p>
    </div>
</div>

</body>
</html>
