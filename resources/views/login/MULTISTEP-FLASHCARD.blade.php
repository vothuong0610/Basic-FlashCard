@php
    use App\Models\data_user;
    $userId = Session::get('loginUser.user_id');
    $hasData = data_user::where('user_id', $userId)->exists();
@endphp

@if ($hasData)
    <script>
        window.location.href = "{{ route('home-master') }}";
    </script>
@endif

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Multi Step Form</title>
    <link rel="stylesheet" href="{{ asset('css/MULTISTEP-FLASHCARD.CSS') }}">
</head>

<body>
    <form action="{{ route('saveDataUser') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="container">
            <!-- Step 1 -->
            <div class="step active" id="step1">
                <div class="header-box">
                    <p>
                        Hey there ! I have a few quick questions for you before you enter
                        the main page, just to help you learn more effectively!
                    </p>
                </div>

                <div class="form-section">
                    <label>When's your birthday? (Just if you feel like sharing)</label>
                    <div class="birthday-inputs">
                        <input type="text" name="day" placeholder="DD" maxlength="2" />
                        <select name="month" id="month">
                            <option value="">MM</option>
                            <option id="1" value="1">January</option>
                            <option id="2" value="2">February</option>
                            <option id="3" value="3">March</option>
                            <option id="4" value="4">April</option>
                            <option id="5" value="5">May</option>
                            <option id="6" value="6">June</option>
                            <option id="7" value="7">July</option>
                            <option id="8" value="8">August</option>
                            <option id="9" value="9">September</option>
                            <option id="10" value="10">October</option>
                            <option id="11" value="11">November</option>
                            <option id="12" value="12">December</option>
                        </select>
                        <input type="text" name="year" placeholder="YYYY" maxlength="4" />
                    </div>
                </div>

                <div class="form-section">
                    <label>What is your current English level?</label>
                    <div class="levels">
                        <div class="level" data-level="A1">
                            <h3>Beginner (A1)</h3>
                            <p>I can understand and use very simple words and phrases.</p>
                        </div>
                        <div class="level" data-level="A2">
                            <h3>Elementary (A2)</h3>
                            <p>
                                I can introduce myself and talk about basic topics like family
                                and daily life.
                            </p>
                        </div>
                        <div class="level" data-level="B1">
                            <h3>Pre-intermediate (B1)</h3>
                            <p>
                                I can handle everyday conversations and understand simple texts.
                            </p>
                        </div>
                        <div class="level" data-level="B2">
                            <h3>Intermediate (B2)</h3>
                            <p>
                                I can speak and write quite well on familiar topics and
                                understand most TV shows.
                            </p>
                        </div>
                        <div class="level" data-level="C1">
                            <h3>Upper-intermediate (C1)</h3>
                            <p>
                                I can use English effectively at work or school and understand
                                complex ideas.
                            </p>
                        </div>
                        <div class="level" data-level="unknown">
                            <h3>I don't know</h3>
                            <p>I'm not sure about my level.</p>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="english_level" id="english_level">
                <button class="btn" onclick="nextStep(event)">Next</button>

            </div>

            <!-- Step 2 -->
            <div class="step" id="step2">
                <div class="title">
                    Hey there ! I have a few quick questions for you before you enter the
                    main page, just to help you learn more effectively!
                </div>

                <h3>Why are you learning English? You can select more than one.</h3>
                <div class="options">
                    <div class="option" data-value="For work or career development">For work or career development</div>
                    <div class="option" data-value="For studying abroad">For studying abroad</div>
                    <div class="option" data-value="For travel">For travel</div>
                    <div class="option" data-value="For daily communication">For daily communication</div>
                    <div class="option" data-value="To take an English exam (IELTS, TOEFL, etc.)">To take an English
                        exam (IELTS, TOEFL, etc.)</div>
                    <div class="option" data-value="Just for fun or self-improvement">Just for fun or self-improvement
                    </div>
                    <div class="option" data-value="To use English on social media or in games">To use English on social
                        media or in games</div>
                    <div class="option" data-value="Because my school or company requires it">Because my school or
                        company requires it</div>
                    <div class="option" data-value="Just for fun / personal interest">Just for fun / personal interest
                    </div>
                    <div class="option" data-value="To make foreign friends or connect with people online">To make
                        foreign friends or connect with people online</div>
                    <div class="option" data-value="To move to another country">To move to another country</div>
                    <div class="option" data-value="Other">Other</div>
                </div>
                <input type="hidden" name="reasons" id="reasons">
                <button class="btn" onclick="prevStep(event)">Back</button>
                <button class="btn" onclick="nextStep(event)">Next</button>
            </div>

            <!-- Step 3 -->
            <div class="step" id="step3">
                <div class="title">
                    Hey there ! I have a few quick questions for you before you enter the
                    main page, just to help you learn more effectively!
                </div>

                <h3>How many hours can you study each day?</h3>

                <div class="optionss">
                    <div class="optionn" data-time="Less than 30 minutes">Less than 30 minutes</div>
                    <div class="optionn" data-time="30 minutes – 1 hour">30 minutes – 1 hour</div>
                    <div class="optionn" data-time="1 – 2 hours">1 – 2 hours</div>
                    <div class="optionn" data-time="2 – 3 hours">2 – 3 hours</div>
                    <div class="optionn" data-time="More than 3 hours">More than 3 hours</div>
                    <div class="optionn" data-time="It depends on the day">It depends on the day</div>
                </div>
                <input type="hidden" name="time_study" id="time_study">
                <button class="btn" onclick="prevStep(event)">Back</button>
                <button type="submit" class="btn">Finish</button>
            </div>

            <!-- Indicator -->
            <div class="indicator">
                <div class="dot active"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>
    </form>
</body>
<script src="{{ asset('js/MULTISTEP.js') }}"></script>
<script>
    // Xử lý chọn level
    const levels = document.querySelectorAll('.level');
    const hiddenInput = document.getElementById('english_level');

    levels.forEach(level => {
        level.addEventListener('click', () => {
            // Xóa class selected cũ
            levels.forEach(l => l.classList.remove('selected'));
            // Thêm class vào thẻ được chọn
            level.classList.add('selected');

            // Gán giá trị data-level vào input ẩn
            hiddenInput.value = level.dataset.level;
        });
    });
    // Xử lý chọn lý do
    const options = document.querySelectorAll('.option');
    const hiddenInputt = document.getElementById('reasons');
    const selected = new Set();

    options.forEach(option => {
        option.addEventListener('click', () => {
            const value = option.dataset.value;

            if (selected.has(value)) {
                selected.delete(value);
                option.classList.remove('selected');
            } else {
                selected.add(value);
                option.classList.add('selected');
            }

            // Gán danh sách đã chọn vào input ẩn, dạng JSON hoặc chuỗi
            hiddenInputt.value = Array.from(selected).join(',');
        });
    });
    // Xử lý chọn time study
    const timeOptions = document.querySelectorAll('.optionn');
    const hiddenTime = document.getElementById('time_study');

    timeOptions.forEach(opt => {
        opt.addEventListener('click', () => {
            // bỏ chọn tất cả
            timeOptions.forEach(o => o.classList.remove('selected'));

            // chọn thẻ hiện tại
            opt.classList.add('selected');

            // gán giá trị vào input ẩn
            hiddenTime.value = opt.dataset.time;
        });
    });
</script>

</html>
