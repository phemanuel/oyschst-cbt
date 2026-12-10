
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Past Questions</title>

    <style>
        @page {
            margin: 35px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.6;
            color: #222;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 16px;
            margin: 0 0 5px;
        }

        .header h3 {
            font-size: 13px;
            margin: 0;
        }

        .details {
            margin-bottom: 25px;
            padding: 10px;
            background: #f5f5f5;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
        }

        .details td {
            padding: 4px;
            vertical-align: top;
        }

        .question {
            margin-bottom: 18px;
            page-break-inside: avoid;
        }

        .question-number {
            font-weight: bold;
            margin-bottom: 5px;
        }

        .options {
            margin-left: 20px;
            margin-top: 8px;
        }

        .option {
            margin-bottom: 4px;
        }

        .answer {
            margin-top: 8px;
            font-weight: bold;
            color: #146c43;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>OYO STATE COLLEGE OF HEALTH SCIENCE AND TECHNOLOGY</h2>
        <h3>PAST EXAMINATION QUESTIONS</h3>
    </div>

    <div class="details">
        <table>
            <tr>
                <td><strong>Programme:</strong> {{ $filters['programme'] }}</td>
                <td><strong>Level:</strong> {{ $filters['level'] }}</td>
            </tr>

            <tr>
                <td><strong>Exam Type:</strong> {{ $filters['exam_type'] }}</td>
                <td><strong>Semester:</strong> {{ $filters['semester'] }}</td>
            </tr>

            <tr>
                <td><strong>Session:</strong> {{ $filters['session'] }}</td>
                <td><strong>Course:</strong> {{ $filters['course'] }}</td>
            </tr>
        </table>
    </div>

    @foreach($questions as $index => $item)

        @php
            // Convert stored HTML into readable text.
            $cleanText = function ($value) {
                $text = (string) ($value ?? '');

                $text = preg_replace(
                    '/<br\s*\/?>/i',
                    "\n",
                    $text
                );

                $text = preg_replace(
                    '/<\/(p|div|li|h[1-6])\s*>/i',
                    "\n",
                    $text
                );

                $text = strip_tags($text);

                $text = html_entity_decode(
                    $text,
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                );

                $text = str_replace("\xC2\xA0", ' ', $text);

                return trim($text);
            };
        @endphp

        <div class="question">

            <div class="question-number">
                Question {{ $index + 1 }}
            </div>

            <div>
                {!! nl2br(e($cleanText($item->question ?? ''))) !!}
            </div>

            @if($isSinglePage)

                <div class="options">

                    @foreach(['a', 'b', 'c', 'd'] as $letter)

                        @php
                            $field = 'option_' . $letter;
                            $option = $cleanText($item->{$field} ?? '');
                        @endphp

                        @if($option !== '')
                            <div class="option">
                                <strong>{{ strtoupper($letter) }}.</strong>
                                {{ $option }}
                            </div>
                        @endif

                    @endforeach

                </div>

            @endif

            <div class="answer">
                Correct Answer:
                {{ $cleanText($item->answer ?? '') }}
            </div>

        </div>

    @endforeach

</body>
</html>
