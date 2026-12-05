<?php

namespace App\Enums;

/**
 * Every capability in the system. Roles are granted permissions in
 * Permission::matrix(); record-level rules ("own", "assigned") live in policies.
 */
enum Permission: string
{
    // Orders
    case OrdersViewAll = 'orders.view-all';
    case OrdersViewOwn = 'orders.view-own';            // sales agent: orders they booked
    case OrdersViewAssigned = 'orders.view-assigned';  // designer / craftsman: orders assigned to them
    case OrdersCreate = 'orders.create';
    case OrdersUpdate = 'orders.update';
    case OrdersCancel = 'orders.cancel';
    case OrdersOverrideCapacity = 'orders.override-capacity';

    // Production
    case DesignsUpload = 'designs.upload';
    case ProductionUpdateStage = 'production.update-stage';
    case ProductionAllocate = 'production.allocate';
    case ProductionLogHours = 'production.log-hours';

    // Finance
    case InvoicesView = 'invoices.view';
    case InvoicesCreate = 'invoices.create';
    case PaymentsRecord = 'payments.record';
    case ReportsView = 'reports.view';
    case ReportsFinance = 'reports.finance';

    // Directory / admin
    case ClientsView = 'clients.view';
    case ClientsManage = 'clients.manage';
    case CatalogueManage = 'catalogue.manage';
    case MaterialsView = 'materials.view';
    case MaterialsManage = 'materials.manage';
    case UsersManage = 'users.manage';
    case DashboardView = 'dashboard.view';

    // Client portal
    case PortalAccess = 'portal.access';

    public function label(): string
    {
        return match ($this) {
            self::OrdersViewAll => 'View all orders',
            self::OrdersViewOwn => 'View orders they booked',
            self::OrdersViewAssigned => 'View orders assigned to them',
            self::OrdersCreate => 'Create orders',
            self::OrdersUpdate => 'Edit orders',
            self::OrdersCancel => 'Cancel orders',
            self::OrdersOverrideCapacity => 'Override capacity warning',
            self::DesignsUpload => 'Upload drawings and revisions',
            self::ProductionUpdateStage => 'Update production stage',
            self::ProductionAllocate => 'Allocate production schedule',
            self::ProductionLogHours => 'Log bench hours',
            self::InvoicesView => 'View invoices and receipts',
            self::InvoicesCreate => 'Generate invoices',
            self::PaymentsRecord => 'Record payments',
            self::ReportsView => 'View and export operational reports',
            self::ReportsFinance => 'View and export financial reports',
            self::ClientsView => 'View clients',
            self::ClientsManage => 'Manage clients',
            self::CatalogueManage => 'Manage product lines',
            self::MaterialsView => 'View materials stock',
            self::MaterialsManage => 'Adjust materials stock',
            self::UsersManage => 'Manage staff and roles',
            self::DashboardView => 'View management dashboard',
            self::PortalAccess => 'Use the client portal',
        };
    }

    public function group(): string
    {
        return ucfirst(explode('.', $this->value)[0]);
    }

    /** @return array<string, array<int, self>> role value => permissions */
    public static function matrix(): array
    {
        return [
            Role::Admin->value => array_values(array_filter(self::cases(), fn (self $p) => $p !== self::PortalAccess && $p !== self::PaymentsRecord)),
            Role::SalesManager->value => [
                self::DashboardView, self::OrdersViewOwn, self::OrdersCreate, self::OrdersUpdate,
                self::InvoicesView, self::ReportsView, self::ClientsView, self::ClientsManage, self::MaterialsView,
            ],
            Role::Designer->value => [
                self::OrdersViewAssigned, self::DesignsUpload, self::ProductionUpdateStage, self::MaterialsView,
            ],
            Role::Craftsman->value => [
                self::OrdersViewAssigned, self::ProductionUpdateStage, self::ProductionLogHours, self::MaterialsView,
            ],
            Role::Accountant->value => [
                self::DashboardView, self::OrdersViewAll, self::InvoicesView, self::InvoicesCreate,
                self::PaymentsRecord, self::ReportsView, self::ReportsFinance, self::ClientsView,
            ],
            Role::Client->value => [self::PortalAccess],
        ];
    }
}
