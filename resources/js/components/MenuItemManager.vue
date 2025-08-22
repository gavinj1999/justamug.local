<template>
  <div class="p-6 bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700">
    <h2 class="text-xl font-bold mb-4 text-gray-900 dark:text-gray-100">Manage Sidebar Menu Items</h2>
    <div v-if="$page.props.flash.success" class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 p-3 mb-4 rounded-lg">
      {{ $page.props.flash.success }}
    </div>

    <!-- Create Form -->
    <div class="mb-6">
      <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Add New Menu Item</h3>
      <form @submit.prevent="createItem" class="space-y-4">
        <div>
          <label class="block mb-1 text-gray-700 dark:text-gray-300">Name</label>
          <input
            v-model="createForm.name"
            type="text"
            class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            required
          />
          <div v-if="$page.props.errors.name" class="text-red-500 dark:text-red-400 text-sm mt-1">
            {{ $page.props.errors.name }}
          </div>
        </div>
        <div>
          <label class="block mb-1 text-gray-700 dark:text-gray-300">URL</label>
          <input
            v-model="createForm.url"
            type="text"
            class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            required
          />
          <div v-if="$page.props.errors.url" class="text-red-500 dark:text-red-400 text-sm mt-1">
            {{ $page.props.errors.url }}
          </div>
        </div>
        <div>
          <label class="block mb-1 text-gray-700 dark:text-gray-300">Order</label>
          <input
            v-model.number="createForm.order"
            type="number"
            class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            required
          />
          <div v-if="$page.props.errors.order" class="text-red-500 dark:text-red-400 text-sm mt-1">
            {{ $page.props.errors.order }}
          </div>
        </div>
        <button
          type="submit"
          class="bg-blue-600 dark:bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors"
        >
          Add Item
        </button>
      </form>
    </div>

    <!-- Menu Items List -->
    <div>
      <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Existing Menu Items</h3>
      <table class="w-full border border-gray-200 dark:border-gray-700">
        <thead>
          <tr class="bg-gray-100 dark:bg-gray-900">
            <th class="border border-gray-200 dark:border-gray-700 p-2 text-left text-gray-900 dark:text-gray-100">Name</th>
            <th class="border border-gray-200 dark:border-gray-700 p-2 text-left text-gray-900 dark:text-gray-100">URL</th>
            <th class="border border-gray-200 dark:border-gray-700 p-2 text-left text-gray-900 dark:text-gray-100">Order</th>
            <th class="border border-gray-200 dark:border-gray-700 p-2 text-left text-gray-900 dark:text-gray-100">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="item in localSidebarMenu.menu_items" :key="item.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
            <td class="border border-gray-200 dark:border-gray-700 p-2 text-gray-900 dark:text-gray-100">{{ item.name }}</td>
            <td class="border border-gray-200 dark:border-gray-700 p-2 text-gray-900 dark:text-gray-100">{{ item.url }}</td>
            <td class="border border-gray-200 dark:border-gray-700 p-2 text-gray-900 dark:text-gray-100">{{ item.order }}</td>
            <td class="border border-gray-200 dark:border-gray-700 p-2">
              <button
                @click="editItem(item)"
                class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 mr-2"
              >
                Edit
              </button>
              <button
                @click="deleteItem(item.id)"
                class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300"
              >
                Delete
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Edit Modal (Inline Form) -->
    <div v-if="editingItem" class="mt-6">
      <h3 class="text-lg font-semibold mb-2 text-gray-900 dark:text-gray-100">Edit Menu Item</h3>
      <form @submit.prevent="updateItem" class="space-y-4">
        <div>
          <label class="block mb-1 text-gray-700 dark:text-gray-300">Name</label>
          <input
            v-model="editForm.name"
            type="text"
            class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            required
          />
          <div v-if="$page.props.errors.name" class="text-red-500 dark:text-red-400 text-sm mt-1">
            {{ $page.props.errors.name }}
          </div>
        </div>
        <div>
          <label class="block mb-1 text-gray-700 dark:text-gray-300">URL</label>
          <input
            v-model="editForm.url"
            type="text"
            class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            required
          />
          <div v-if="$page.props.errors.url" class="text-red-500 dark:text-red-400 text-sm mt-1">
            {{ $page.props.errors.url }}
          </div>
        </div>
        <div>
          <label class="block mb-1 text-gray-700 dark:text-gray-300">Order</label>
          <input
            v-model.number="editForm.order"
            type="number"
            class="w-full border p-2 rounded-lg bg-gray-50 dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:ring-blue-500 dark:focus:ring-blue-400 focus:border-blue-500 dark:focus:border-blue-400"
            required
          />
          <div v-if="$page.props.errors.order" class="text-red-500 dark:text-red-400 text-sm mt-1">
            {{ $page.props.errors.order }}
          </div>
        </div>
        <div class="space-x-2">
          <button
            type="submit"
            class="bg-blue-600 dark:bg-blue-700 text-white px-4 py-2 rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors"
          >
            Update
          </button>
          <button
            @click="editingItem = null"
            class="bg-gray-300 dark:bg-gray-600 text-gray-900 dark:text-gray-100 px-4 py-2 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 transition-colors"
          >
            Cancel
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue';

export default {
  props: {
    sidebarMenu: Object,
  },
  setup(props) {
    // Create a reactive local copy of sidebarMenu to update after CRUD operations
    const localSidebarMenu = ref(props.sidebarMenu);

    return {
      localSidebarMenu,
    };
  },
  data() {
    return {
      createForm: {
        name: '',
        url: '',
        order: 0,
        menu_type_id: this.sidebarMenu.id,
      },
      editForm: {
        id: null,
        name: '',
        url: '',
        order: 0,
        menu_type_id: this.sidebarMenu.id,
      },
      editingItem: null,
    };
  },
  methods: {
    createItem() {
      this.$inertia.post(route('menu-items.store'), this.createForm, {
        onSuccess: (page) => {
          this.createForm.name = '';
          this.createForm.url = '';
          this.createForm.order = 0;
          // Update localSidebarMenu with new data from the server
          this.localSidebarMenu = page.props.sidebarMenu;
        },
      });
    },
    editItem(item) {
      this.editForm.id = item.id;
      this.editForm.name = item.name;
      this.editForm.url = item.url;
      this.editForm.order = item.order;
      this.editingItem = item;
    },
    updateItem() {
      this.$inertia.put(route('menu-items.update', this.editForm.id), this.editForm, {
        onSuccess: (page) => {
          this.editingItem = null;
          // Update localSidebarMenu with new data from the server
          this.localSidebarMenu = page.props.sidebarMenu;
        },
      });
    },
    deleteItem(id) {
      if (confirm('Are you sure you want to delete this menu item?')) {
        this.$inertia.delete(route('menu-items.destroy', id), {
          onSuccess: (page) => {
            // Update localSidebarMenu with new data from the server
            this.localSidebarMenu = page.props.sidebarMenu;
          },
        });
      }
    },
  },
};
</script>
