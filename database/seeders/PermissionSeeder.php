<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Every permission checked in routes, controllers and sidebar (@can / @canany)
        $permissions = [
            // Role
            'add.role', 'view.role', 'edit.role', 'delete.role',

            // Organization
            'add.organization', 'view.organization', 'edit.organization', 'delete.organization',

            // Organization Access
            'add.organization-access', 'view.organization-access', 'edit.organization-access', 'delete.organization-access',

            // Organization Roles
            'add.organization-role', 'view.organization-role', 'edit.organization-role', 'delete.organization-role',

            // Permission
            'add.permission', 'view.permission', 'edit.permission', 'delete.permission',

            // Home Tab
            'add.hometab', 'view.hometab', 'edit.hometab', 'delete.hometab',

            // Promotion
            'add.promotion', 'view.promotion', 'edit.promotion', 'delete.promotion',

            // Store (Warehouse)
            'add.store', 'view.store', 'edit.store', 'delete.store',

            // Category / SubCategory
            'add.category', 'view.category', 'edit.category', 'delete.category',
            'add.subcategory', 'view.subcategory', 'edit.subcategory', 'delete.subcategory',

            // Brand
            'add.brand', 'view.brand', 'edit.brand', 'delete.brand',

            // Variation Attribute
            'add.variation-attribute', 'view.variation-attribute', 'edit.variation-attribute', 'delete.variation-attribute',

            // Unit
            'add.unit', 'view.unit', 'edit.unit', 'delete.unit',

            // Item
            'add.item', 'view.item', 'edit.item', 'delete.item',

            // User
            'add.user', 'view.user', 'edit.user', 'delete.user',

            // Driver list / Driver / Assign Driver
            'add.driverlist', 'view.driverlist', 'edit.driverlist', 'delete.driverlist',
            'add.driver', 'view.driver', 'edit.driver', 'delete.driver',
            'view.assign-driver', 'assign.driver',

            // Inventory
            'add.inventory', 'view.inventory', 'edit.inventory', 'delete.inventory',

            // Vendor
            'add.vendor', 'view.vendor', 'edit.vendor', 'delete.vendor',

            // Retailer
            'add.retailer', 'view.retailer', 'edit.retailer', 'delete.retailer',

            // Wholesaler
            'add.wholesaler', 'view.wholesaler', 'edit.wholesaler', 'delete.wholesaler',

            // Wholesaler Price
            'add.wholesaler-price', 'view.wholesaler-price', 'edit.wholesaler-price', 'delete.wholesaler-price',

            // Discount / Loyalty / Coupon
            'add.discount', 'view.discount', 'edit.discount', 'delete.discount',
            'add.loyalty', 'view.loyalty', 'edit.loyalty', 'delete.loyalty',
            'add.coupon', 'view.coupon', 'edit.coupon', 'delete.coupon',

            // Order
            'add.order', 'view.order', 'edit.order', 'delete.order',

            // Invoice
            'add.invoice', 'view.invoice', 'edit.invoice', 'delete.invoice',

            // Refund / Return Refund Policy
            'add.refund', 'view.refund', 'edit.refund', 'delete.refund',
            'view.return-refund', 'edit.return-refund',

            // Notification
            'add.notification', 'view.notification', 'edit.notification', 'delete.notification',

            // Fiscal Year Setup
            'add.fiscalyear', 'view.fiscalyear', 'edit.fiscalyear', 'delete.fiscalyear',

            // Org Fiscal Years
            'add.org-fiscalyear', 'view.org-fiscalyear', 'edit.org-fiscalyear', 'delete.org-fiscalyear',

            // Purchase Voucher / Purchase Return
            'add.purchase-voucher', 'view.purchase-voucher', 'edit.purchase-voucher', 'delete.purchase-voucher',
            'add.purchase-return', 'view.purchase-return', 'edit.purchase-return', 'delete.purchase-return',

            // Sales / Sales Return
            'add.sales', 'view.sales', 'edit.sales', 'delete.sales',
            'add.sales-return', 'view.sales-return', 'edit.sales-return', 'delete.sales-return',

            // Terms & Conditions / Privacy Policy
            'view.terms-conditions', 'edit.terms-conditions',

            // Policies (Refund Policy)
            'view.refunds-policy',

            // Reports
            'view.report',
            'view.report-sales',
            'view.inventory-report',
            'view.heatmap',
        ];

        foreach (array_unique($permissions) as $permission) {
            DB::table('permissions')->insertOrIgnore([
                'id'         => Str::uuid()->toString(),
                'name'       => $permission,
                'guard_name' => 'web',
                'status'     => 'Y',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
