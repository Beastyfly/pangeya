const { createApp } = Vue;

const MarketplaceApp = {
    data() {
        return {
            items: [],
            filters: {
                countries: [],
                categories: [],
            },
            search: '',
            selectedCountries: [],
            selectedCategories: [],
            loading: false,
            detail: null,
        };
    },
    mounted() {
        this.fetchFilters();
        this.fetchList();
    },
    methods: {
        fetchFilters() {
            BX.ajax.runComponentAction('pang:marketplace', 'getFilters', {
                mode: 'class',
                method: 'GET',
            }).then(response => {
                this.filters = response.data;
            });
        },
        fetchList() {
            this.loading = true;
            BX.ajax.runComponentAction('pang:marketplace', 'getList', {
                mode: 'class',
                method: 'GET',
                data: {
                    search: this.search,
                    country: this.selectedCountries,
                    category: this.selectedCategories,
                }
            }).then(response => {
                this.items = response.data.items;
                this.loading = false;
                // после обновления DOM сообщаем, что разметка готова
                this.$nextTick(() => document.dispatchEvent(new Event('marketplace-ready')));
            });
        },
        onSearch() {
            this.fetchList();
        },
        onFilterChange() {
            this.fetchList();
        },
        showDetail(id) {
            BX.ajax.runComponentAction('pang:marketplace', 'getDetail', {
                mode: 'class',
                method: 'GET',
                data: { id }
            }).then(response => {
                this.detail = response.data.item;
            });
        },
        closeDetail() {
            this.detail = null;
        }
    },
    template: `
    <div class='marketplace__row'>
      <aside id='marketplace-filter' class='marketplace__filter'>
        <div class='marketplace__filter-wrapper'>
          <div class='marketplace__filter-inner'>
            <a href='#' class='marketplace__filter-close'>Фильтры</a>
            <div class='marketplace__search--mobile'>
              <input type='text' class='mdf_textinput text' placeholder='Введите нужный вам маркетплейс' v-model='search' @input='onSearch'>
            </div>
            <a href='#' class='marketplace__list-link marketplace__list-link--open'>Список маркетплейсов</a>
            <div class='marketplace__sidebar--mobile marketplace__sidebar--ru'>
              <div class='widget widget-meta-data-filter'>
                <h3>Фильтр по странам</h3>
                <div>
                  <ul class='mdf_taxonomy_check_list'>
                    <li v-for='country in filters.countries' :key='country.ID'>
                      <label>
                        <input type='checkbox' :value='country.ID' v-model='selectedCountries' @change='onFilterChange'>
                        {{ country.NAME }}
                      </label>
                    </li>
                  </ul>
                </div>
                <h3>Фильтр по категориям</h3>
                <div>
                  <ul class='mdf_taxonomy_check_list'>
                    <li v-for='category in filters.categories' :key='category.ID'>
                      <label>
                        <input type='checkbox' :value='category.ID' v-model='selectedCategories' @change='onFilterChange'>
                        {{ category.NAME }}
                      </label>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </aside>
      <div class='marketplace__body'>
        <div class='marketplace__search--desktop'>
          <input type='text' class='mdf_textinput text' placeholder='Введите нужный вам маркетплейс' v-model='search' @input='onSearch'>
        </div>
        <a href='#' class='marketplace__filter-btn'>Фильтры</a>
        <div class='marketplace__items'>
          <div v-if='loading'>Загрузка...</div>
          <div v-else>
            <div v-if='items.length === 0'>Нет результатов</div>
            <div v-else>
              <div class='marketplace__item' v-for='item in items' :key='item.ID'>
                <a :href='item.URL' class='marketplace__item-wrapper' target='_blank'>
                  <div class='marketplace__item-image'>
                    <img :src='item.IMAGE' :alt='item.NAME'>
                  </div>
                  <div class='marketplace__item-title'>{{ item.NAME }}</div>
                  <div class='marketplace__item-count'>Посещений в месяц: {{ item.COUNT }}</div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    `
};

createApp(MarketplaceApp).mount('#marketplace-app');

// Слушаем событие инициализации и запускаем Swiper только когда контейнер уже в DOM
document.addEventListener('marketplace-ready', () => {
    if (!window.Swiper) return; // библиотека ещё не загружена
    // избегаем повторной инициализации
    const wrapper = document.querySelector('.marketplace__items');
    if (!wrapper || wrapper.classList.contains('swiper-initialized')) return;

    // добавляем необходимые классы, если их нет (упрощённый вариант)
    wrapper.classList.add('swiper');
    wrapper.querySelectorAll('.marketplace__item').forEach(el => el.classList.add('swiper-slide'));

    // eslint-disable-next-line no-new
    new Swiper('.marketplace__items', {
        slidesPerView: 'auto',
        spaceBetween: 16,
        loop: false,
    });
}); 