<?php

namespace Database\Seeders;

use App\Models\DishCategory;
use App\Models\Favorite;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Review::query()->delete();
        Favorite::query()->delete();
        Recipe::query()->delete();
        Ingredient::query()->delete();
        DishCategory::query()->delete();

        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
                'remember_token' => \Illuminate\Support\Str::random(10),
            ]
        );

        User::factory(4)->create();

        $categoryData = [
            'Завтраки' => 'Легкие и сытные блюда для начала дня',
            'Супы' => 'Первые блюда на каждый день',
            'Салаты' => 'Холодные закуски и салаты',
            'Основные блюда' => 'Горячие блюда из мяса, птицы, рыбы и пасты',
            'Десерты' => 'Сладкая выпечка и десерты',
        ];

        $categoryIds = [];
        foreach ($categoryData as $name => $description) {
            $categoryIds[$name] = DishCategory::create([
                'name' => $name,
                'description' => $description,
            ])->id;
        }

        $ingredientData = [
            ['name' => 'яйца', 'category' => 'Мясо', 'calories_per_100g' => 155],
            ['name' => 'молоко', 'category' => 'Молочные продукты', 'calories_per_100g' => 42],
            ['name' => 'сыр твёрдый', 'category' => 'Молочные продукты', 'calories_per_100g' => 350],
            ['name' => 'томаты', 'category' => 'Овощи', 'calories_per_100g' => 18],
            ['name' => 'соль', 'category' => 'Специи', 'calories_per_100g' => 0],
            ['name' => 'перец чёрный молотый', 'category' => 'Специи', 'calories_per_100g' => 251],
            ['name' => 'сливочное масло', 'category' => 'Молочные продукты', 'calories_per_100g' => 717],
            ['name' => 'овсяные хлопья', 'category' => 'Зерновые', 'calories_per_100g' => 370],
            ['name' => 'сахар', 'category' => 'Зерновые', 'calories_per_100g' => 387],
            ['name' => 'яблоко', 'category' => 'Фрукты', 'calories_per_100g' => 52],
            ['name' => 'свекла', 'category' => 'Овощи', 'calories_per_100g' => 43],
            ['name' => 'говядина', 'category' => 'Мясо', 'calories_per_100g' => 250],
            ['name' => 'капуста белокачанная', 'category' => 'Овощи', 'calories_per_100g' => 25],
            ['name' => 'картофель', 'category' => 'Овощи', 'calories_per_100g' => 77],
            ['name' => 'морковь', 'category' => 'Овощи', 'calories_per_100g' => 41],
            ['name' => 'лук репчатый', 'category' => 'Овощи', 'calories_per_100g' => 40],
            ['name' => 'томатная паста', 'category' => 'Овощи', 'calories_per_100g' => 82],
            ['name' => 'сметана', 'category' => 'Молочные продукты', 'calories_per_100g' => 206],
            ['name' => 'лавровый лист', 'category' => 'Специи', 'calories_per_100g' => 313],
            ['name' => 'куриная грудка', 'category' => 'Мясо', 'calories_per_100g' => 165],
            ['name' => 'лапша яичная', 'category' => 'Зерновые', 'calories_per_100g' => 138],
            ['name' => 'петрушка', 'category' => 'Овощи', 'calories_per_100g' => 36],
            ['name' => 'салат романо', 'category' => 'Овощи', 'calories_per_100g' => 17],
            ['name' => 'сухарики панировка', 'category' => 'Зерновые', 'calories_per_100g' => 370],
            ['name' => 'пармезан', 'category' => 'Молочные продукты', 'calories_per_100g' => 431],
            ['name' => 'соус цезарь', 'category' => 'Специи', 'calories_per_100g' => 150],
            ['name' => 'лимон', 'category' => 'Фрукты', 'calories_per_100g' => 29],
            ['name' => 'колбаса варёная', 'category' => 'Мясо', 'calories_per_100g' => 290],
            ['name' => 'огурцы маринованные', 'category' => 'Овощи', 'calories_per_100g' => 11],
            ['name' => 'зелёный горошек', 'category' => 'Овощи', 'calories_per_100g' => 81],
            ['name' => 'майонез', 'category' => 'Специи', 'calories_per_100g' => 680],
            ['name' => 'оливковое масло', 'category' => 'Специи', 'calories_per_100g' => 884],
            ['name' => 'розмарин сушёный', 'category' => 'Специи', 'calories_per_100g' => 331],
            ['name' => 'говяжий фарш', 'category' => 'Мясо', 'calories_per_100g' => 250],
            ['name' => 'подсолнечное масло', 'category' => 'Специи', 'calories_per_100g' => 884],
            ['name' => 'макароны спагетти', 'category' => 'Зерновые', 'calories_per_100g' => 371],
            ['name' => 'маскарпоне', 'category' => 'Молочные продукты', 'calories_per_100g' => 429],
            ['name' => 'савоярди', 'category' => 'Зерновые', 'calories_per_100g' => 400],
            ['name' => 'какао-порошок', 'category' => 'Фрукты', 'calories_per_100g' => 228],
            ['name' => 'мука пшеничная', 'category' => 'Зерновые', 'calories_per_100g' => 339],
            ['name' => 'разрыхлитель', 'category' => 'Специи', 'calories_per_100g' => 0],
            ['name' => 'корица молотые', 'category' => 'Специи', 'calories_per_100g' => 247],
            ['name' => 'чеснок', 'category' => 'Овощи', 'calories_per_100g' => 149],
            ['name' => 'кофе растворимый', 'category' => 'Фрукты', 'calories_per_100g' => 200],
        ];

        $ingredientIds = [];
        foreach ($ingredientData as $data) {
            $ingredientIds[$data['name']] = Ingredient::create($data)->id;
        }

        $recipeData = [
            [
                'title' => 'Омлет с сыром и томатами',
                'description' => 'Нежный омлет с расплавленным сыром и свежими томатами — идеальный завтрак.',
                'instructions' => "Яйца взбейте с молоком, добавьте соль и перец. На сковороде разогрейте сливочное масло. Вылейте яичную массу, посыпьте тертым сыром и нарезанными томатами. Готовьте под крышкой до загустения.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 482.11,
                'category' => 'Завтраки',
                'ingredients' => [
                    'яйца' => 150,
                    'молоко' => 50,
                    'сыр твёрдый' => 40,
                    'томаты' => 80,
                    'соль' => 2,
                    'перец чёрный молотый' => 1,
                    'сливочное масло' => 10,
                ],
            ],
            [
                'title' => 'Овсяная каша с яблоком',
                'description' => 'Сытная овсяная каша на молоке с яблоком — полезный старт дня.',
                'instructions' => "Овсяные хлопья залейте молоком и варите на медленном огне 7-10 минут. Добавьте нарезанное яблоко, сахар и сливочное масло. Посолите и дайте настояться под крышкой 3 минуты.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 431.40,
                'category' => 'Завтраки',
                'ingredients' => [
                    'овсяные хлопья' => 50,
                    'молоко' => 200,
                    'яблоко' => 100,
                    'сахар' => 10,
                    'сливочное масло' => 10,
                    'соль' => 2,
                ],
            ],
            [
                'title' => 'Борщ классический',
                'description' => 'Насыщенный борщ на говядине со свёклой, капустой и сметаной.',
                'instructions' => "Говядину отварите до готовности, бульон процедите. Добавьте нарезанную свёклу, капусту, картофель, морковь и лук. Заправьте томатной пастой, варите 20 минут. Подавайте со сметаной и зеленью.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 818.85,
                'category' => 'Супы',
                'ingredients' => [
                    'говядина' => 200,
                    'свекла' => 100,
                    'капуста белокачанная' => 150,
                    'картофель' => 150,
                    'морковь' => 50,
                    'лук репчатый' => 40,
                    'томатная паста' => 20,
                    'сметана' => 30,
                    'лавровый лист' => 1,
                    'соль' => 5,
                    'перец чёрный молотый' => 2,
                ],
            ],
            [
                'title' => 'Куриный суп с лапшой',
                'description' => 'Легкий куриный суп с домашней лапшой и овощами.',
                'instructions' => "Куриную грудку отварите, извлеките и нарежьте кусочками. В бульон добавьте лапшу, морковь и лук. Варите до готовности лапши. Верните курицу, посолите, посыпьте петрушкой.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 370.40,
                'category' => 'Супы',
                'ingredients' => [
                    'куриная грудка' => 150,
                    'лапша яичная' => 60,
                    'морковь' => 50,
                    'лук репчатый' => 40,
                    'петрушка' => 10,
                    'соль' => 5,
                ],
            ],
            [
                'title' => 'Салат Цезарь с курицей',
                'description' => 'Классический салат Цезарь с жареной курицей, пармезаном и хрустящими сухариками.',
                'instructions' => "Куриную грудку обжарьте на сковороде, нарежьте полосками. Порвите листья салата романо, добавьте сухарики и тертый пармезан. Заправьте соусом Цезарь, добавьте сваренное яйцо и сок лимона.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 460.80,
                'category' => 'Салаты',
                'ingredients' => [
                    'куриная грудка' => 100,
                    'салат романо' => 60,
                    'сухарики панировка' => 20,
                    'пармезан' => 20,
                    'соус цезарь' => 30,
                    'яйца' => 50,
                    'лимон' => 10,
                ],
            ],
            [
                'title' => 'Салат Оливье',
                'description' => 'Любимый новогодний салат Оливье с колбасой, яйцами и майонезом.',
                'instructions' => "Картофель и морковь отварите в мундире, очистите и нарежьте кубиками. Яйца сварите вкрутую и нарежьте. Колбасу, огурцы и зеленый горошек нарежьте или добавьте целиком. Смешайте все ингредиенты, заправьте майонезом, посолите и поперчите.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 1041.12,
                'category' => 'Салаты',
                'ingredients' => [
                    'картофель' => 150,
                    'морковь' => 50,
                    'яйца' => 100,
                    'колбаса варёная' => 100,
                    'огурцы маринованные' => 60,
                    'зелёный горошек' => 50,
                    'майонез' => 60,
                    'соль' => 5,
                    'перец чёрный молотый' => 2,
                ],
            ],
            [
                'title' => 'Курица запечённая с картофелем',
                'description' => 'Запечённая куриная грудка с картофелем, морковью и ароматным розмарином.',
                'instructions' => "Курицу нарежьте кусочками, посолите и поперчите. Картофель нарежьте дольками, морковь кольцами. Смешайте с оливковым маслом и розмарином. Выложите на противень и запекайте при 200°C 30-35 минут.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 727.84,
                'category' => 'Основные блюда',
                'ingredients' => [
                    'куриная грудка' => 200,
                    'картофель' => 200,
                    'морковь' => 50,
                    'лук репчатый' => 50,
                    'чеснок' => 10,
                    'оливковое масло' => 20,
                    'розмарин сушёный' => 2,
                    'соль' => 5,
                    'перец чёрный молотый' => 2,
                ],
            ],
            [
                'title' => 'Макароны по-флотски',
                'description' => 'Горячие макароны с говяжьим фаршем и луком — простое и сытное блюдо.',
                'instructions' => "Фарш обжарьте с нарезанным луком на подсолнечном масле. Добавьте отваренные макароны, перемешайте. Посолите и поперчите по вкусу. Подавайте горячим.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 899.62,
                'category' => 'Основные блюда',
                'ingredients' => [
                    'говяжий фарш' => 150,
                    'макароны спагетти' => 100,
                    'лук репчатый' => 40,
                    'подсолнечное масло' => 15,
                    'соль' => 5,
                    'перец чёрный молотый' => 2,
                ],
            ],
            [
                'title' => 'Тирамису',
                'description' => 'Итальянский десерт с маскарпоне, савоярди и какао.',
                'instructions' => "Яйца отделите от белков. Желтки взбейте с сахаром, добавьте маскарпоне. Белки взбейте в пену и аккуратно соедините с массой. Савоярди смочите в кофе, выложите слоями в форму, чередуя с кремом. Посыпьте какао и поставьте в холодильник на 4 часа.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 1184.70,
                'category' => 'Десерты',
                'ingredients' => [
                    'маскарпоне' => 150,
                    'савоярди' => 50,
                    'яйца' => 100,
                    'сахар' => 40,
                    'какао-порошок' => 5,
                    'кофе растворимый' => 10,
                ],
            ],
            [
                'title' => 'Яблочный шарлотка',
                'description' => 'Пышный яблочный шарлотка с корицей — простой домашний пирог.',
                'instructions' => "Яйца взбейте с сахаром до пышной пены. Добавьте муку с разрыхлителем, перемешайте. Яблоки нарежьте дольками и посыпьте корицей. Выложите тесто в форму, сверху яблоки. Выпекайте при 180°C 40-45 минут.",
                'image' => 'https://picsum.photos/400/300',
                'total_calories' => 1672.84,
                'category' => 'Десерты',
                'ingredients' => [
                    'яблоко' => 200,
                    'мука пшеничная' => 150,
                    'яйца' => 150,
                    'сахар' => 120,
                    'сливочное масло' => 50,
                    'корица молотые' => 2,
                    'разрыхлитель' => 5,
                ],
            ],
        ];

        foreach ($recipeData as $data) {
            $recipe = Recipe::create([
                'user_id' => $admin->id,
                'dish_category_id' => $categoryIds[$data['category']],
                'title' => $data['title'],
                'description' => $data['description'],
                'instructions' => $data['instructions'],
                'image' => $data['image'],
                'total_calories' => $data['total_calories'],
            ]);

            foreach ($data['ingredients'] as $ingredientName => $quantity) {
                $recipe->ingredients()->attach($ingredientIds[$ingredientName], [
                    'quantity' => $quantity,
                ]);
            }
        }

        $reviewTexts = [
            'Очень вкусно, рекомендую!',
            'Просто и быстро, получилось отлично.',
            'Мне понравилось, приготовлю ещё.',
            'Вкусное блюдо, спасибо за рецепт.',
            'Отлично для ужина.',
            'Сделал по рецепту, всем понравилось.',
            'Простой и вкусный рецепт.',
            'Буду готовить часто.',
        ];

        $users = User::all();
        foreach (Recipe::all() as $recipe) {
            foreach (Arr::random($reviewTexts, random_int(2, 3)) as $text) {
                Review::create([
                    'recipe_id' => $recipe->id,
                    'user_id' => $users->random()->id,
                    'text' => $text,
                    'rating' => random_int(3, 5),
                ]);
            }
        }

        foreach (Recipe::inRandomOrder()->limit(5)->get() as $recipe) {
            Favorite::create([
                'user_id' => $admin->id,
                'recipe_id' => $recipe->id,
            ]);
        }
    }
}
