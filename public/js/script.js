// =====================================
// PENGATURAN AWAL
// =====================================

const recipeList = document.getElementById('recipeList');
const searchInput = document.getElementById('searchInput');
const emptyMessage = document.getElementById('emptyMessage');

let recipes = [];
let selectedCategory = 'Semua';


// =====================================
// MENGAMBIL DATA DARI REST API
// =====================================

async function loadRecipes() {
    try {
        const response = await fetch('/api/resep');

        if (!response.ok) {
            throw new Error('Gagal mengambil data resep.');
        }

        const result = await response.json();

        recipes = result.data || [];

        displayRecipes();

    } catch (error) {
        recipeList.textContent = 'Terjadi kesalahan saat memuat resep. Silakan coba lagi.';
        console.error(error);
    }
}


// =====================================
// MENAMPILKAN KARTU RESEP
// =====================================

function displayRecipes() {
    const keyword = searchInput.value.toLowerCase();

    const filteredRecipes = recipes.filter(recipe => {
        const matchesName = recipe.nama.toLowerCase().includes(keyword);

        const matchesCategory =
            selectedCategory === 'Semua' ||
            recipe.kategori === selectedCategory;

        return matchesName && matchesCategory;
    });

    recipeList.innerHTML = '';

    emptyMessage.hidden = filteredRecipes.length !== 0;

    filteredRecipes.forEach(recipe => {
        const card = document.createElement('article');
        card.className = 'recipe-card';

        const image = document.createElement('img');
        image.className = 'recipe-image';
        image.src = 'https://images.unsplash.com/photo-1547592180-85f173990554?w=600&auto=format&fit=crop&q=80';
        image.alt = recipe.nama;
        image.onerror = function () {
            this.style.display = 'none';
        };

        const info = document.createElement('div');
        info.className = 'recipe-info';

        const category = document.createElement('span');
        category.className = 'recipe-category';
        category.textContent = recipe.kategori;

        const title = document.createElement('h3');
        title.textContent = recipe.nama;

        const description = document.createElement('p');
        description.textContent = recipe.deskripsi || 'Resep masakan rumahan.';

        const meta = document.createElement('div');
        meta.className = 'recipe-meta';

        const time = document.createElement('span');
        time.textContent = '⏱ ' + (recipe.waktu_menit || '-') + ' menit';

        const servings = document.createElement('span');
        servings.textContent = '🍽 ' + (recipe.porsi || '-') + ' porsi';

        const button = document.createElement('button');
        button.className = 'detail-button';
        button.textContent = 'Lihat Resep';

        button.addEventListener('click', function () {
            showRecipeDetail(recipe);
        });

        meta.append(time, servings);
        info.append(category, title, description, meta, button);
        card.append(image, info);

        recipeList.appendChild(card);
    });
}


// =====================================
// PENCARIAN RESEP
// =====================================

searchInput.addEventListener('input', displayRecipes);


// =====================================
// FILTER KATEGORI
// =====================================

const filterButtons = document.querySelectorAll('.filter-button');

filterButtons.forEach(button => {
    button.addEventListener('click', function () {
        filterButtons.forEach(item => {
            item.classList.remove('active');
        });

        this.classList.add('active');

        selectedCategory = this.dataset.category;

        displayRecipes();
    });
});


// =====================================
// DETAIL RESEP
// =====================================

function showRecipeDetail(recipe) {
    let dialog = document.getElementById('recipeDialog');

    if (!dialog) {
        dialog = document.createElement('dialog');
        dialog.id = 'recipeDialog';
        dialog.className = 'recipe-dialog';
        document.body.appendChild(dialog);
    }

    dialog.innerHTML = '';

    const closeButton = document.createElement('button');
    closeButton.className = 'close-dialog';
    closeButton.textContent = 'Tutup';
    closeButton.addEventListener('click', () => dialog.close());

    const title = document.createElement('h2');
    title.textContent = recipe.nama;

    const description = document.createElement('p');
    description.textContent = recipe.deskripsi || 'Tidak ada deskripsi.';

    const ingredientTitle = document.createElement('h3');
    ingredientTitle.textContent = 'Bahan-bahan';

    const ingredientList = document.createElement('ul');

    const ingredients = Array.isArray(recipe.bahan)
        ? recipe.bahan
        : [];

    ingredients.forEach(item => {
        const li = document.createElement('li');
        li.textContent = typeof item === 'string'
            ? item
            : Object.values(item).join(': ');

        ingredientList.appendChild(li);
    });

    const stepTitle = document.createElement('h3');
    stepTitle.textContent = 'Langkah Memasak';

    const stepList = document.createElement('ol');

    const steps = Array.isArray(recipe.langkah)
        ? recipe.langkah
        : [];

    steps.forEach(item => {
        const li = document.createElement('li');
        li.textContent = typeof item === 'string'
            ? item
            : Object.values(item).join(': ');

        stepList.appendChild(li);
    });

    dialog.append(
        closeButton,
        title,
        description,
        ingredientTitle,
        ingredientList,
        stepTitle,
        stepList
    );

    dialog.showModal();
}


// =====================================
// MENJALANKAN APLIKASI
// =====================================

loadRecipes();
