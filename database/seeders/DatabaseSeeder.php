<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'user_name' => 'john_doe',
                'password' => Hash::make('123456'),
                'password_confirmation' => Hash::make('123456'),
                'email' => 'john@example.com',
                'fullname' => 'John Doe',
                'description' => 'Sinh viên thích học tiếng Anh giao tiếp',
                'avatar' => 'john.png',
                'total_points' => 1200,
                'total_study_time' => 480,
                'information' => 'Mục tiêu IELTS 7.0',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_name' => 'anna_smith',
                'password' => Hash::make('123456'),
                'password_confirmation' => Hash::make('123456'),
                'email' => 'anna@example.com',
                'fullname' => 'Anna Smith',
                'description' => 'Người mới học tiếng Anh',
                'avatar' => 'anna.png',
                'total_points' => 600,
                'total_study_time' => 240,
                'information' => 'Muốn học tiếng Anh du lịch',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /* ================= FRIENDS ================= */
        DB::table('friends')->insert([
            // ['sender_id' => 1, 'receiver_id' => 2, 'status' => 'accepted', 'created_at' => Carbon::now()],
            // ['sender_id' => 1, 'receiver_id' => 3, 'status' => 'pending', 'created_at' => Carbon::now()],
            // ['sender_id' => 2, 'receiver_id' => 1, 'status' => 'accepted', 'created_at' => Carbon::now()],
            // ['sender_id' => 2, 'receiver_id' => 4, 'status' => 'declined', 'created_at' => Carbon::now()],
        ]);


        DB::table('data_users')->insert([
            // [
            //     // 'birthday' => ,
            //     'title' => 'Personal Information',
            //     'description' => 'Please enter your personal information.',
            //     'created_at' => Carbon::now(),
            //     'updated_at' => Carbon::now(),
            // ],
            // [
            //     'step' => 2,
            //     'title' => 'Account Details',
            //     'description' => 'Set up your account details.',
            //     'created_at' => Carbon::now(),
            //     'updated_at' => Carbon::now(),
            // ],
            // [
            //     'step' => 3,
            //     'title' => 'Profile Setup',
            //     'description' => 'Complete your profile setup.',
            //     'created_at' => Carbon::now(),
            //     'updated_at' => Carbon::now(),
            // ],
        ]);

        /* ================= STUDY SETS ================= */
        DB::table('study_sets')->insert([
            [
                'user_id' => 1,
                'title' => 'Basic Vocabulary',
                'type' => '1',
                'description' => 'Từ vựng cơ bản dùng trong giao tiếp hàng ngày',
                'image' => 'images/basic_english.jpg',
                'estimated_time' => 30,
                'is_public' => true,
                'created_at' => now(),
            ],
            [
                'user_id' => 1,
                'title' => 'English Grammar Structures',
                'type' => '2',
                'description' => 'Các cấu trúc ngữ pháp quan trọng',
                'image' => 'images/grammar.jpg',
                'estimated_time' => 60,
                'is_public' => true,
                'created_at' => now(),
            ],
        ]);

        /* ================= VOCABULARY (30 từ) ================= */
        $vocabularies = [
            ['Hello','Xin chào','Hello, how are you?'],
            ['Goodbye','Tạm biệt','Goodbye, see you tomorrow!'],
            ['Book','Quyển sách','This is my favorite book.'],
            ['School','Trường học','She goes to school every day.'],
            ['Teacher','Giáo viên','The teacher is very kind.'],
            ['Student','Học sinh','I am a student.'],
            ['Computer','Máy tính','This computer is very fast.'],
            ['Phone','Điện thoại','I lost my phone yesterday.'],
            ['Table','Cái bàn','There is a book on the table.'],
            ['Chair','Cái ghế','He sat on the chair.'],
            ['Food','Đồ ăn','Vietnamese food is delicious.'],
            ['Water','Nước','I need a glass of water.'],
            ['Coffee','Cà phê','I drink coffee every morning.'],
            ['Beautiful','Đẹp','The weather is beautiful today.'],
            ['Handsome','Đẹp trai','He is very handsome.'],
            ['Journey','Chuyến đi','We had a long journey.'],
            ['Airport','Sân bay','I will go to the airport tomorrow.'],
            ['Music','Âm nhạc','I like listening to music.'],
            ['Movie','Bộ phim','That movie is interesting.'],
            ['Happy','Vui vẻ','I am happy today.'],
            ['Sad','Buồn','She looks sad.'],
            ['Friend','Bạn bè','He is my best friend.'],
            ['Family','Gia đình','My family is very important to me.'],
            ['Love','Tình yêu','Love makes life better.'],
            ['Work','Công việc','I work in a company.'],
            ['Holiday','Kỳ nghỉ','We will travel on holiday.'],
            ['Language','Ngôn ngữ','English is an international language.'],
            ['Study','Học','I study English every day.'],
            ['Game','Trò chơi','He likes playing video games.'],
            ['Travel','Du lịch','I want to travel to Japan.'],
        ];

        foreach ($vocabularies as $vocab) {
            DB::table('vocabulary')->insert([
                'set_id' => 1,
                'word' => $vocab[0],
                'meaning' => $vocab[1],
                'example' => $vocab[2],
                'image' => strtolower($vocab[0]).'.png',
                'audio' => strtolower($vocab[0]).'.mp3',
                'check' => false,
                'created_at' => now(),
            ]);
        }

        /* ================= GRAMMAR (20 cấu trúc) ================= */
        $grammars = [
            ['Present Simple','Diễn tả thói quen, sự thật hiển nhiên','I go to school every day.'],
            ['Present Continuous','Hành động đang xảy ra tại thời điểm nói','She is reading a book now.'],
            ['Past Simple','Hành động đã xảy ra trong quá khứ','I watched a movie yesterday.'],
            ['Past Continuous','Hành động đang diễn ra tại một thời điểm quá khứ','I was studying at 8 pm yesterday.'],
            ['Future Simple','Hành động sẽ xảy ra trong tương lai','I will visit Ha Noi next week.'],
            ['Future Continuous','Hành động đang diễn ra ở tương lai','This time tomorrow, I will be flying to Paris.'],
            ['Present Perfect','Hành động bắt đầu trong quá khứ và còn tiếp tục','I have lived here for 5 years.'],
            ['Present Perfect Continuous','Hành động kéo dài liên tục đến hiện tại','She has been studying for 3 hours.'],
            ['Past Perfect','Hành động đã hoàn thành trước quá khứ','I had finished my homework before 8 pm.'],
            ['Future Perfect','Hành động hoàn thành trước một thời điểm tương lai','I will have finished this project by tomorrow.'],
            ['Modal Verbs','Dùng để chỉ khả năng, xin phép, nghĩa vụ','You must do your homework.'],
            ['Passive Voice','Câu bị động','The book was written by her.'],
            ['Comparatives','So sánh hơn','This book is cheaper than that one.'],
            ['Superlatives','So sánh nhất','She is the most beautiful girl in my class.'],
            ['Conditional Type 1','Điều kiện có thật ở hiện tại/tương lai','If it rains, I will stay at home.'],
            ['Conditional Type 2','Điều kiện không có thật ở hiện tại','If I were you, I would study harder.'],
            ['Conditional Type 3','Điều kiện không có thật trong quá khứ','If I had known, I would have helped you.'],
            ['Relative Clauses','Mệnh đề quan hệ','The man who is standing there is my teacher.'],
            ['Reported Speech','Câu tường thuật','He said that he was busy.'],
            ['Gerund & Infinitive','Danh động từ & động từ nguyên mẫu','I enjoy reading books. / I want to study abroad.'],
        ];

        foreach ($grammars as $g) {
            DB::table('grammar')->insert([
                'set_id' => 2,
                'title' => $g[0],
                'description' => $g[1],
                'example' => $g[2],
                'created_at' => now(),
            ]);
        }

        /* ================= EXERCISES ================= */
        DB::table('exercises')->insert([
            [
                'set_id' => 1,
                'type' => 'vocab',
                'question' => 'What is the meaning of "Book"?',
                'answer' => 'Quyển sách',
                'options' => json_encode(['Quyển sách','Bàn','Trường học','Máy tính']),
            ],
            [
                'set_id' => 2,
                'type' => 'grammar',
                'question' => 'Choose the correct form: She ___ to school every day.',
                'answer' => 'goes',
                'options' => json_encode(['go','goes','going','gone']),
            ],
        ]);

        /* ================= PRACTICE ================= */
        DB::table('practice')->insert([
            [
                'sentence' => 'I get up early every morning to exercise.',
                'translation' => 'Tôi dậy sớm mỗi sáng để tập thể dục.',
                'word' => 'exercise'
            ],
            [
                'sentence' => 'She always helps her mother cook dinner.',
                'translation' => 'Cô ấy luôn giúp mẹ nấu bữa tối.',
                'word' => 'cook'
            ],
            [
                'sentence' => 'He is reading a very interesting book.',
                'translation' => 'Anh ấy đang đọc một quyển sách rất thú vị.',
                'word' => 'reading'
            ],
            [
                'sentence' => 'They play football in the park every weekend.',
                'translation' => 'Họ chơi bóng đá ở công viên mỗi cuối tuần.',
                'word' => 'football'
            ],
            [
                'sentence' => 'The sun rises in the east and sets in the west.',
                'translation' => 'Mặt trời mọc ở phía đông và lặn ở phía tây.',
                'word' => 'sun'
            ],
            [
                'sentence' => 'I love learning new languages.',
                'translation' => 'Tôi thích học các ngôn ngữ mới.',
                'word' => 'languages'
            ],
            [
                'sentence' => 'He goes to work by bus every day.',
                'translation' => 'Anh ấy đi làm bằng xe buýt mỗi ngày.',
                'word' => 'bus'
            ],
            [
                'sentence' => 'The baby is sleeping peacefully.',
                'translation' => 'Em bé đang ngủ yên bình.',
                'word' => 'sleeping'
            ],
            [
                'sentence' => 'We visited a beautiful beach last summer.',
                'translation' => 'Chúng tôi đã đến thăm một bãi biển đẹp vào mùa hè năm ngoái.',
                'word' => 'beach'
            ],
            [
                'sentence' => 'My father builds houses near our home.',
                'translation' => 'Cha tôi xây nhà gần nhà chúng tôi.',
                'word' => 'builds'
            ],
            [
                'sentence' => 'She bought a new dress for the party.',
                'translation' => 'Cô ấy đã mua một chiếc váy mới cho bữa tiệc.',
                'word' => 'dress'
            ],
            [
                'sentence' => 'He listens to music while studying.',
                'translation' => 'Anh ấy nghe nhạc trong khi học.',
                'word' => 'music'
            ],
            [
                'sentence' => 'It is raining heavily outside.',
                'translation' => 'Trời đang mưa to bên ngoài.',
                'word' => 'raining'
            ],
            [
                'sentence' => 'They are watching an action movie.',
                'translation' => 'Họ đang xem một bộ phim hành động.',
                'word' => 'movie'
            ],
            [
                'sentence' => 'She speaks English very well.',
                'translation' => 'Cô ấy nói tiếng Anh rất giỏi.',
                'word' => 'English'
            ],
            [
                'sentence' => 'I am writing an email to my teacher.',
                'translation' => 'Tôi đang viết email cho giáo viên của tôi.',
                'word' => 'email'
            ],
            [
                'sentence' => 'We usually eat lunch at school.',
                'translation' => 'Chúng tôi thường ăn trưa ở trường.',
                'word' => 'lunch'
            ],
            [
                'sentence' => 'My mother works in a restaurant.',
                'translation' => 'Mẹ tôi làm việc trong một nhà hàng.',
                'word' => 'restaurant'
            ],
            [
                'sentence' => 'He can run faster than his friends.',
                'translation' => 'Anh ấy có thể chạy nhanh hơn bạn bè của mình.',
                'word' => 'run'
            ],
            [
                'sentence' => 'The cat is hiding under the table.',
                'translation' => 'Con mèo đang trốn dưới bàn.',
                'word' => 'cat'
            ],
            [
                'sentence' => 'I am studying programming at the academy.',
                'translation' => 'Tôi đang học lập trình tại học viện.',
                'word' => 'programming'
            ],
            [
                'sentence' => 'She drinks a glass of milk every morning.',
                'translation' => 'Cô ấy uống một ly sữa mỗi sáng.',
                'word' => 'milk'
            ],
            [
                'sentence' => 'The children are playing in the yard.',
                'translation' => 'Bọn trẻ đang chơi ở sân.',
                'word' => 'children'
            ],
            [
                'sentence' => 'He forgot to bring his umbrella.',
                'translation' => 'Anh ấy quên mang ô theo.',
                'word' => 'umbrella'
            ],
            [
                'sentence' => 'We are planning a trip to the mountains.',
                'translation' => 'Chúng tôi đang lên kế hoạch cho một chuyến đi lên núi.',
                'word' => 'trip'
            ],
            [
                'sentence' => 'I cleaned my room this morning.',
                'translation' => 'Tôi đã dọn phòng của mình sáng nay.',
                'word' => 'cleaned'
            ],
            [
                'sentence' => 'She smiled when she saw her best friend.',
                'translation' => 'Cô ấy mỉm cười khi thấy người bạn thân nhất của mình.',
                'word' => 'smiled'
            ],
            [
                'sentence' => 'They need to finish their homework before dinner.',
                'translation' => 'Họ cần hoàn thành bài tập về nhà trước bữa tối.',
                'word' => 'homework'
            ],
            [
                'sentence' => 'He is fixing his motorbike in the yard.',
                'translation' => 'Anh ấy đang sửa xe máy trong sân.',
                'word' => 'fixing'
            ],
            [
                'sentence' => 'We watched fireworks on New Year’s Eve.',
                'translation' => 'Chúng tôi xem pháo hoa vào đêm giao thừa.',
                'word' => 'fireworks'
            ],
        ]);

        /* ================= USER PROGRESS ================= */
        DB::table('user_progress')->insert([
            [
                'user_id' => 1,
                'set_id' => 1,
                'learned_at' => now(),
            ],
            [
                'user_id' => 1,
                'set_id' => 2,
                'learned_at' => now(),
            ]
        ]);

        /* ================= ROLES & PERMISSIONS ================= */
        DB::table('roles')->insert([
            ['role_name' => 'Admin'],
            ['role_name' => 'Teacher'],
            ['role_name' => 'Student'],
        ]);

        DB::table('role_user')->insert([
            ['role_id' => 3, 'user_id' => 1],
            ['role_id' => 3, 'user_id' => 2],
        ]);

        DB::table('permissions')->insert([
            ['permission_name' => 'create_set'],
            ['permission_name' => 'edit_set'],
            ['permission_name' => 'delete_set'],
            ['permission_name' => 'view_set'],
        ]);

        DB::table('permission_role')->insert([
            ['permission_id' => 1, 'role_id' => 1],
            ['permission_id' => 2, 'role_id' => 1],
            ['permission_id' => 3, 'role_id' => 1],
            ['permission_id' => 4, 'role_id' => 1],
            ['permission_id' => 4, 'role_id' => 2],
            ['permission_id' => 4, 'role_id' => 3],
        ]);

    }
}