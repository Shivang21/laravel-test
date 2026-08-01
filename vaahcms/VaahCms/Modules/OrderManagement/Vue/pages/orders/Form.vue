<script setup>
import {onMounted, ref, watch, computed} from "vue";
import { useRootStore } from '@/stores/root'
import { useorderStore } from '@/stores/store-orders'
import { useproductStore } from '@/stores/store-products'
import { usecustomerStore } from '@/stores/store-customers'

import {useRoute} from 'vue-router';

const root = useRootStore();
const store = useorderStore();
const productStore = useproductStore();
const customerStore = usecustomerStore();
const route = useRoute();

onMounted(async () => {
    /**
     * Fetch the record from the database
     */
    if((!store.item || Object.keys(store.item).length < 1)
            && route.params && route.params.id)
    {
        await store.getItem(route.params.id);
    }

    await store.getFormMenu();
    await productStore.getList();
    await customerStore.getList();
});

//--------form_menu
const form_menu = ref();
const toggleFormMenu = (event) => {
    form_menu.value.toggle(event);
};
//--------/form_menu

// Computed for filtered products
const activeProducts = computed(() => {
    if (!productStore.list || !productStore.list.data) return [];
    return productStore.list.data.filter(p => p.is_active === 1);
});

const activeCustomers = computed(() => {
    if (!customerStore.list || !customerStore.list.data) return [];
    return customerStore.list.data.filter(c => c.is_active === 1);
});

const calculateOrderTotal = () => {
    if (!store.item || !store.item.items) return;
    const total = store.item.items.reduce((sum, item) => {
        return sum + (parseFloat(item.total_price) || 0);
    }, 0);
    store.item.total = parseFloat(total.toFixed(2));
};

const formatNumber = (value, decimals = 2) => {
    return parseFloat(value || 0).toFixed(decimals);
};

// Watch for item changes to recalculate totals
watch(() => store.item.items, (newItems) => {
    if (newItems) {
        calculateOrderTotal();
    }
}, { deep: true });

const calculateItemTotal = (item) => {
    if (item.quantity && item.unit_price) {
        item.total_price = parseFloat((item.quantity * item.unit_price).toFixed(2));
        calculateOrderTotal();
    }
};

const addOrderItem = () => {
    if (!store.item.items) {
        store.item.items = [];
    }
    store.item.items.push({
        product_id: '',
        quantity: 1,
        unit_price: 0,
        total_price: 0
    });
};

const removeOrderItem = (index) => {
    store.item.items.splice(index, 1);
    calculateOrderTotal();
};

const onProductSelect = (item, productId) => {
    const product = activeProducts.value.find(p => p.id == productId);
    if (product) {
        item.product_id = productId;
        item.unit_price = parseFloat(product.price);
        calculateItemTotal(item);
    }
};

</script>
<template>


    <Panel :pt="root.panel_pt">


        <template class="p-1" #header>


            <div class="flex flex-row">
                <div class="p-panel-title">
                        <span v-if="store.item && store.item.id">
                            Update Order
                        </span>
                    <span v-else>
                            Create Order
                        </span>
                </div>

            </div>


        </template>

        <template #icons>


            <div class="p-inputgroup">

                <Button class="p-button-sm"
                        v-tooltip.left="'View'"
                        v-if="store.item && store.item.id"
                        data-testid="orders-view_item"
                        @click="store.toView(store.item)"
                        icon="pi pi-eye"/>

                <Button label="Save"
                        class="p-button-sm"
                        v-if="store.item && store.item.id"
                        data-testid="orders-save"
                        @click="store.itemAction('save')"
                        icon="pi pi-save"/>

                <Button label="Create & New"
                        v-else
                        @click="store.itemAction('create-and-new')"
                        class="p-button-sm"
                        data-testid="orders-create-and-new"
                        icon="pi pi-save"/>


                <!--form_menu-->
                <Button
                        type="button"
                        @click="toggleFormMenu"
                        class="p-button-sm"
                        data-testid="orders-form-menu"
                        icon="pi pi-angle-down"
                        aria-haspopup="true"/>

                <Menu ref="form_menu"
                      :model="store.form_menu_list"
                      :popup="true" />
                <!--/form_menu-->


                <Button class="p-button-primary p-button-sm"
                        icon="pi pi-times"
                        data-testid="orders-to-list"
                        @click="store.toList()">
                </Button>
            </div>


        </template>

        <div v-if="store.item" class="mt-2">

            <Message severity="error"
                     class="p-container-message mb-3"
                     :closable="false"
                     icon="pi pi-trash"
                     v-if="store.item.deleted_at">

                <div class="flex align-items-center justify-content-between">

                    <div class="">
                        Deleted {{store.item.deleted_at}}
                    </div>

                    <div class="ml-3">
                        <Button label="Restore"
                                class="p-button-sm"
                                data-testid="orders-item-restore"
                                @click="store.itemAction('restore')">
                        </Button>
                    </div>

                </div>

            </Message>

            <!-- Customer Selection -->
            <FloatLabel class="my-3" :variant="store.float_label_variants">
                <Select class="w-full"
                        name="orders-customer_id"
                        data-testid="orders-customer_id"
                        id="orders-customer_id"
                        v-model="store.item.customer_id"
                        :options="activeCustomers"
                        optionLabel="name"
                        optionValue="id"
                        placeholder="Select Customer"
                        required/>
                <label for="orders-customer_id">Customer *</label>
            </FloatLabel>

            <!-- Order Number -->
            <FloatLabel class="my-3" :variant="store.float_label_variants">
                <InputText class="w-full"
                           name="orders-order_number"
                           data-testid="orders-order_number"
                           id="orders-order_number"
                           v-model="store.item.order_number" required/>
                <label for="orders-order_number">Order Number *</label>
            </FloatLabel>

            <!-- Status -->
            <FloatLabel class="my-3" :variant="store.float_label_variants">
                <Select class="w-full"
                        name="orders-status"
                        data-testid="orders-status"
                        id="orders-status"
                        v-model="store.item.status"
                        :options="['pending', 'confirmed', 'cancelled']"
                        placeholder="Select Status"
                        required/>
                <label for="orders-status">Status *</label>
            </FloatLabel>

            <!-- Order Items Section -->
            <div class="mt-4 mb-4">
                <div class="flex justify-content-between align-items-center mb-2">
                    <h5 class="m-0">Order Items</h5>
                    <Button label="Add Item"
                            class="p-button-sm"
                            icon="pi pi-plus"
                            @click="addOrderItem"/>
                </div>

                <div v-if="store.item.items && store.item.items.length > 0">
                    <div class="p-datatable p-component">
                        <table class="p-datatable-table">
                            <thead>
                            <tr>
                                <th style="width: 30%">Product *</th>
                                <th style="width: 15%">Quantity *</th>
                                <th style="width: 20%">Unit Price</th>
                                <th style="width: 20%">Total Price</th>
                                <th style="width: 5%"></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="(item, index) in store.item.items" :key="index">
                                <td>
                                    <FloatLabel variant="in">
                                        <Select class="w-full"
                                                :name="'orders-item-product-' + index"
                                                v-model="item.product_id"
                                                :options="activeProducts"
                                                optionLabel="name"
                                                optionValue="id"
                                                placeholder="Select Product"
                                                @change="onProductSelect(item, $event.value)"
                                                required/>
                                        <label>Product</label>
                                    </FloatLabel>
                                </td>
                                <td>
                                    <FloatLabel variant="in">
                                        <InputNumber class="w-full"
                                                     :name="'orders-item-quantity-' + index"
                                                     v-model="item.quantity"
                                                     :min="1"
                                                     :step="1"
                                                     @update:modelValue="calculateItemTotal(item)"/>
                                        <label>Qty</label>
                                    </FloatLabel>
                                </td>
                                <td>
                                    <FloatLabel variant="in">
                                        <InputNumber class="w-full"
                                                     :name="'orders-item-unit_price-' + index"
                                                     v-model="item.unit_price"
                                                     :min="0.01"
                                                     :step="0.01"
                                                     :readonly="!!item.product_id"
                                                     @update:modelValue="calculateItemTotal(item)"/>
                                        <label>Unit Price</label>
                                    </FloatLabel>
                                </td>
                                <td>
                                    <FloatLabel variant="in">
                                        <InputText class="w-full font-bold"
                                                   :name="'orders-item-total_price-' + index"
                                                   v-model="item.total_price"
                                                   readonly/>
                                        <label>Total</label>
                                    </FloatLabel>
                                </td>
                                <td>
                                    <Button class="p-button-danger p-button-sm p-button-rounded"
                                            icon="pi pi-trash"
                                            @click="removeOrderItem(index)"
                                            :disabled="store.item.items.length <= 1"/>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div v-else class="text-center p-4 text-gray-500">
                    No items added yet. Click "Add Item" to add order items.
                </div>
            </div>

            <!-- Order Total -->
            <div class="mt-4 p-3 bg-gray-50 rounded border">
                <div class="flex justify-content-between align-items-center">
                    <span class="font-bold text-lg">Order Total:</span>
                    <span class="font-bold text-xl text-primary">{{ formatNumber(store.item.total) }}</span>
                </div>
            </div>

        </div>
    </Panel>


</template>