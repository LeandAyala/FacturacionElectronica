<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260511165755 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Se crean registros para las tablas de central.roles y central.permisos. Además, se crean dos usuarios super administradores';
    }

    public function up(Schema $schema): void
    {
        /** Registro de la tabla central.roles */
        /** ---------------------------------- */

        $this->addSql(
        "
            INSERT INTO central.roles(id,nombre) VALUES
            (NEXTVAL('central.roles_id_seq'), 'Usuario'),
            (NEXTVAL('central.roles_id_seq'), 'Usuario Compuconta'),
            (NEXTVAL('central.roles_id_seq'), 'Administrador')
        ");

        /** Registro de la tabla central.permios */
        /** ------------------------------------ */

        $this->addSql(
        "
            INSERT INTO central.permisos(id,nombre) VALUES
            (NEXTVAL('central.permisos_id_seq'), 'Facturación electrónica'),
            (NEXTVAL('central.permisos_id_seq'), 'Nómina electrónica'),
            (NEXTVAL('central.permisos_id_seq'), 'Documentos soporte'),
            (NEXTVAL('central.permisos_id_seq'), 'RADIAN'),
            (NEXTVAL('central.permisos_id_seq'), 'Vincular empresas')
        ");

        /** Se crean usuarios super administradores */
        /** --------------------------------------- */

        $this->addSql(
        "
            INSERT INTO central.usuarios(id,username,email,response_google,fecha_ultimo_ingreso,estado,super_administrador,rol_id) VALUES
            (NEXTVAL('central.usuarios_id_seq'), 'jcasanova@compuconta.com', 'jcasanova@compuconta.com', null, null, 3, true, (SELECT id FROM central.roles WHERE nombre = 'Administrador')),
            (NEXTVAL('central.usuarios_id_seq'), 'gerencia@compuconta.com', 'gerencia@compuconta.com', null, null, 3, true, (SELECT id FROM central.roles WHERE nombre = 'Administrador'))
        ");
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA facturacion');
        $this->addSql('CREATE SEQUENCE facturacion.migrations_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.users_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_organizations_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.countries_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.departments_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.municipalities_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_document_identifications_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.taxes_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_regimes_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_liabilities_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.payment_forms_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.payment_methods_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.discounts_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_currencies_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.unit_measures_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.reference_prices_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_documents_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_item_identifications_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_operations_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_environments_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.languages_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.companies_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.software_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.certificates_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.resolutions_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.logs_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.sends_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.documents_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.events_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_workers_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.sub_type_workers_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.payroll_type_document_identifications_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.payroll_periods_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_contracts_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_overtime_surcharges_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_disabilities_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_law_deductions_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.health_type_document_identifications_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.health_type_users_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.document_payrolls_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.health_contracting_payment_methods_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.health_coverages_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.health_type_operations_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_payroll_adjust_notes_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.administrators_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.credit_note_discrepancy_responses_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.debit_note_discrepancy_responses_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_discounts_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_rejections_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.received_documents_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_generation_transmitions_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.type_spds_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.incoterms_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.credit_note_discrepancy_responses_sd_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.prepaid_payment_types_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.items_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_service_groups_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_external_causes_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_cies_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_collection_concepts_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_procedure_codes_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_consultation_purposes_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_care_modalities_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_services_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_genders_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_other_services_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_main_diagnosis_types_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_user_types_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_user_entry_routes_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_zones_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_configurations_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_service_providers_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.whatsapp_configs_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_patients_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_appointments_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.company_user_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.rips_documents_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE facturacion.customers_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE facturacion.administrators (id BIGINT DEFAULT nextval(\'facturacion.administrators_id_seq\'::regclass) NOT NULL, identification_number VARCHAR(191) NOT NULL, dv CHAR(1) DEFAULT NULL, name VARCHAR(191) NOT NULL, address VARCHAR(191) DEFAULT NULL, phone VARCHAR(191) DEFAULT NULL, email VARCHAR(191) NOT NULL, contact_name VARCHAR(191) DEFAULT NULL, password VARCHAR(191) DEFAULT NULL, plan VARCHAR(191) DEFAULT NULL, state BOOLEAN DEFAULT true NOT NULL, observation VARCHAR(191) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX administrators_email_unique ON facturacion.administrators (email)');
        $this->addSql('CREATE UNIQUE INDEX administrators_identification_number_unique ON facturacion.administrators (identification_number)');
        $this->addSql('CREATE TABLE facturacion.certificates (id BIGINT DEFAULT nextval(\'facturacion.certificates_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, name VARCHAR(191) NOT NULL, password VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, expiration_date TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_DC42FAD9979B1AD6 ON facturacion.certificates (company_id)');
        $this->addSql('CREATE TABLE facturacion.companies (id BIGINT DEFAULT nextval(\'facturacion.companies_id_seq\'::regclass) NOT NULL, user_id BIGINT NOT NULL, identification_number VARCHAR(191) NOT NULL, dv CHAR(1) DEFAULT NULL, language_id BIGINT NOT NULL, tax_id BIGINT NOT NULL, type_environment_id BIGINT NOT NULL, type_operation_id BIGINT NOT NULL, type_document_identification_id BIGINT NOT NULL, country_id BIGINT NOT NULL, type_currency_id BIGINT NOT NULL, type_organization_id BIGINT NOT NULL, type_regime_id BIGINT NOT NULL, type_liability_id BIGINT NOT NULL, municipality_id BIGINT NOT NULL, merchant_registration VARCHAR(191) NOT NULL, address VARCHAR(191) NOT NULL, phone VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, payroll_type_environment_id BIGINT NOT NULL, password VARCHAR(191) DEFAULT NULL, newpassword VARCHAR(191) DEFAULT NULL, type_plan_id BIGINT NOT NULL, start_plan_date TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, state BOOLEAN DEFAULT true NOT NULL, type_plan2_id BIGINT NOT NULL, type_plan3_id BIGINT NOT NULL, type_plan4_id BIGINT NOT NULL, absolut_plan_documents BIGINT DEFAULT 0, start_plan_date2 TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, start_plan_date3 TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, start_plan_date4 TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, absolut_start_plan_date TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, eqdocs_type_environment_id BIGINT NOT NULL, allow_seller_login BOOLEAN DEFAULT false NOT NULL, graphic_representation_template INT DEFAULT 2 NOT NULL, support_document_type_environment_id BIGINT DEFAULT NULL, event_type_environment_id BIGINT DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX companies_identification_number_unique ON facturacion.companies (identification_number)');
        $this->addSql('CREATE INDEX IDX_B317AF9EC6FD1300 ON facturacion.companies (type_environment_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9EC3EF8F86 ON facturacion.companies (type_operation_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E258A6E21 ON facturacion.companies (type_document_identification_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9EF92F3E70 ON facturacion.companies (country_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E733D56E7 ON facturacion.companies (type_currency_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9EC5FC37AA ON facturacion.companies (type_organization_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E81219424 ON facturacion.companies (type_regime_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E99CB459A ON facturacion.companies (type_liability_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9EAE6F181C ON facturacion.companies (municipality_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E31A56495 ON facturacion.companies (event_type_environment_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E8AE0A684 ON facturacion.companies (support_document_type_environment_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E6E13764F ON facturacion.companies (type_plan2_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9EA76ED395 ON facturacion.companies (user_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E82F1BAF4 ON facturacion.companies (language_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9EB2A824D8 ON facturacion.companies (tax_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E65F23DEE ON facturacion.companies (payroll_type_environment_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9EC0B86D6E ON facturacion.companies (type_plan_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9E4B782993 ON facturacion.companies (type_plan4_id)');
        $this->addSql('CREATE INDEX IDX_B317AF9ED6AF112A ON facturacion.companies (type_plan3_id)');
        $this->addSql('CREATE TABLE facturacion.company_user (id BIGINT DEFAULT nextval(\'facturacion.company_user_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, user_id BIGINT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_9F9ACD21A76ED395 ON facturacion.company_user (user_id)');
        $this->addSql('CREATE INDEX IDX_9F9ACD21979B1AD6 ON facturacion.company_user (company_id)');
        $this->addSql('CREATE TABLE facturacion.countries (id BIGINT DEFAULT nextval(\'facturacion.countries_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, codigo_iso VARCHAR(191) DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.credit_note_discrepancy_responses (id BIGINT DEFAULT nextval(\'facturacion.credit_note_discrepancy_responses_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.credit_note_discrepancy_responses_sd (id BIGINT DEFAULT nextval(\'facturacion.credit_note_discrepancy_responses_sd_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.customers (identification_number VARCHAR(15) NOT NULL, dv VARCHAR(1) DEFAULT NULL, name VARCHAR(120) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, address VARCHAR(120) DEFAULT NULL, email VARCHAR(120) DEFAULT NULL, password VARCHAR(191) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, newpassword VARCHAR(191) DEFAULT NULL, companies_id BIGINT DEFAULT NULL, id BIGINT DEFAULT nextval(\'facturacion.customers_id_seq\'::regclass) NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX customers_identification_number_companies_id_unique ON facturacion.customers (identification_number, companies_id)');
        $this->addSql('CREATE INDEX IDX_53004B856AE4741E ON facturacion.customers (companies_id)');
        $this->addSql('CREATE TABLE facturacion.debit_note_discrepancy_responses (id BIGINT DEFAULT nextval(\'facturacion.debit_note_discrepancy_responses_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.departments (id BIGINT DEFAULT nextval(\'facturacion.departments_id_seq\'::regclass) NOT NULL, country_id BIGINT NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_ACAF04E5F92F3E70 ON facturacion.departments (country_id)');
        $this->addSql('CREATE TABLE facturacion.discounts (id BIGINT DEFAULT nextval(\'facturacion.discounts_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.document_payrolls (id BIGINT DEFAULT nextval(\'facturacion.document_payrolls_id_seq\'::regclass) NOT NULL, identification_number BIGINT DEFAULT NULL, state_document_id INT DEFAULT 1 NOT NULL, type_document_id BIGINT NOT NULL, prefix CHAR(191) DEFAULT NULL, consecutive VARCHAR(191) NOT NULL, xml VARCHAR(191) DEFAULT NULL, pdf VARCHAR(191) DEFAULT NULL, cune VARCHAR(191) DEFAULT NULL, employee_id VARCHAR(191) DEFAULT NULL, date_issue TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, accrued_total NUMERIC(18, 2) NOT NULL, deductions_total NUMERIC(18, 2) NOT NULL, total_payroll NUMERIC(18, 2) NOT NULL, request_api JSON DEFAULT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, xml_file_name VARCHAR(191) DEFAULT NULL, next_consecutive VARCHAR(191) DEFAULT NULL, send_email_success VARCHAR(191) DEFAULT NULL, send_email_date_time VARCHAR(191) DEFAULT NULL, response_api JSON DEFAULT NULL, response_dian JSON DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX document_payrolls_employee_id_index ON facturacion.document_payrolls (employee_id)');
        $this->addSql('CREATE INDEX document_payrolls_state_document_id_index ON facturacion.document_payrolls (state_document_id)');
        $this->addSql('CREATE INDEX document_payrolls_date_issue_index ON facturacion.document_payrolls (date_issue)');
        $this->addSql('CREATE INDEX document_payrolls_type_document_id_index ON facturacion.document_payrolls (type_document_id)');
        $this->addSql('CREATE INDEX document_payrolls_cune_index ON facturacion.document_payrolls (cune)');
        $this->addSql('CREATE INDEX document_payrolls_consecutive_index ON facturacion.document_payrolls (consecutive)');
        $this->addSql('CREATE INDEX document_payrolls_prefix_index ON facturacion.document_payrolls (prefix)');
        $this->addSql('CREATE INDEX document_payrolls_identification_number_index ON facturacion.document_payrolls (identification_number)');
        $this->addSql('CREATE TABLE facturacion.documents (id BIGINT DEFAULT nextval(\'facturacion.documents_id_seq\'::regclass) NOT NULL, state_document_id INT DEFAULT 1 NOT NULL, type_document_id BIGINT NOT NULL, prefix CHAR(191) DEFAULT NULL, number VARCHAR(191) NOT NULL, xml VARCHAR(191) DEFAULT NULL, cufe VARCHAR(191) DEFAULT NULL, type_invoice_id INT DEFAULT NULL, client_id VARCHAR(25) NOT NULL, client JSON NOT NULL, currency_id INT NOT NULL, date_issue TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, reference_id INT DEFAULT NULL, note_concept_id INT DEFAULT NULL, sale DOUBLE PRECISION NOT NULL, total_discount DOUBLE PRECISION NOT NULL, taxes JSON DEFAULT NULL, total_tax DOUBLE PRECISION NOT NULL, subtotal DOUBLE PRECISION NOT NULL, total DOUBLE PRECISION NOT NULL, version_ubl_id INT NOT NULL, ambient_id INT NOT NULL, request_api JSON DEFAULT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, pdf VARCHAR(191) DEFAULT NULL, identification_number VARCHAR(25) DEFAULT NULL, customer VARCHAR(15) NOT NULL, aceptacion BOOLEAN DEFAULT false NOT NULL, send_email_success BOOLEAN DEFAULT false NOT NULL, send_email_date_time TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, cude_aceptacion VARCHAR(191) DEFAULT NULL, payload_aceptacion JSON DEFAULT NULL, response_api JSON DEFAULT NULL, response_dian JSON DEFAULT NULL, xml_file_name VARCHAR(191) DEFAULT NULL, next_consecutive VARCHAR(191) DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX documents_prefix_index ON facturacion.documents (prefix)');
        $this->addSql('CREATE INDEX documents_identification_number_index ON facturacion.documents (identification_number)');
        $this->addSql('CREATE INDEX documents_state_document_id_index ON facturacion.documents (state_document_id)');
        $this->addSql('CREATE INDEX documents_date_issue_index ON facturacion.documents (date_issue)');
        $this->addSql('CREATE INDEX documents_type_document_id_index ON facturacion.documents (type_document_id)');
        $this->addSql('CREATE INDEX documents_cufe_index ON facturacion.documents (cufe)');
        $this->addSql('CREATE INDEX documents_number_index ON facturacion.documents (number)');
        $this->addSql('CREATE INDEX documents_customer_index ON facturacion.documents (customer)');
        $this->addSql('CREATE TABLE facturacion.employees (identification_number VARCHAR(15) NOT NULL, first_name VARCHAR(120) DEFAULT NULL, middle_name VARCHAR(120) DEFAULT NULL, surname VARCHAR(120) DEFAULT NULL, second_surname VARCHAR(120) DEFAULT NULL, address VARCHAR(120) DEFAULT NULL, email VARCHAR(120) DEFAULT NULL, password VARCHAR(191) DEFAULT NULL, newpassword VARCHAR(191) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (identification_number))');
        $this->addSql('CREATE TABLE facturacion.events (id BIGINT DEFAULT nextval(\'facturacion.events_id_seq\'::regclass) NOT NULL, name VARCHAR(100) NOT NULL, code VARCHAR(5) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.health_contracting_payment_methods (id BIGINT DEFAULT nextval(\'facturacion.health_contracting_payment_methods_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.health_coverages (id BIGINT DEFAULT nextval(\'facturacion.health_coverages_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.health_type_document_identifications (id BIGINT DEFAULT nextval(\'facturacion.health_type_document_identifications_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.health_type_operations (id BIGINT DEFAULT nextval(\'facturacion.health_type_operations_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.health_type_users (id BIGINT DEFAULT nextval(\'facturacion.health_type_users_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.incoterms (id BIGINT DEFAULT nextval(\'facturacion.incoterms_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.items (id BIGINT DEFAULT nextval(\'facturacion.items_id_seq\'::regclass) NOT NULL, date_of_due DATE DEFAULT NULL, sale_unit_price NUMERIC(16, 6) NOT NULL, purchase_unit_price NUMERIC(16, 6) DEFAULT \'0\' NOT NULL, commission_amount NUMERIC(8, 2) DEFAULT NULL, amount_plastic_bag_taxes NUMERIC(6, 2) DEFAULT \'0.1\' NOT NULL, calculate_quantity BOOLEAN DEFAULT false NOT NULL, sale_unit_price_set NUMERIC(16, 6) DEFAULT NULL, is_set BOOLEAN DEFAULT false NOT NULL, lots_enabled BOOLEAN DEFAULT false NOT NULL, series_enabled BOOLEAN DEFAULT false NOT NULL, percentage_of_profit NUMERIC(12, 2) DEFAULT \'0\' NOT NULL, has_perception BOOLEAN DEFAULT false NOT NULL, percentage_perception NUMERIC(12, 2) DEFAULT NULL, attributes JSON DEFAULT NULL, active BOOLEAN DEFAULT true NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, status BOOLEAN DEFAULT true NOT NULL, apply_store BOOLEAN DEFAULT false NOT NULL, item_type_id CHAR(2) NOT NULL, name VARCHAR(500) DEFAULT NULL, model VARCHAR(255) DEFAULT NULL, lot_code VARCHAR(255) DEFAULT NULL, second_name VARCHAR(500) DEFAULT NULL, description VARCHAR(500) DEFAULT NULL, internal_id VARCHAR(100) DEFAULT NULL, commission_type VARCHAR(255) DEFAULT NULL, image VARCHAR(255) DEFAULT \'imagen-no-disponible.jpg\' NOT NULL, image_small VARCHAR(255) DEFAULT \'imagen-no-disponible.jpg\' NOT NULL, image_medium VARCHAR(255) DEFAULT \'imagen-no-disponible.jpg\' NOT NULL, companies_id BIGINT DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX items_name_unique ON facturacion.items (name)');
        $this->addSql('CREATE UNIQUE INDEX items_internal_id_unique ON facturacion.items (internal_id)');
        $this->addSql('CREATE INDEX IDX_D6AFF0586AE4741E ON facturacion.items (companies_id)');
        $this->addSql('CREATE TABLE facturacion.languages (id BIGINT DEFAULT nextval(\'facturacion.languages_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.logs (id BIGINT DEFAULT nextval(\'facturacion.logs_id_seq\'::regclass) NOT NULL, user_id BIGINT DEFAULT NULL, payload JSON NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_99AD23B7A76ED395 ON facturacion.logs (user_id)');
        $this->addSql('CREATE TABLE facturacion.migrations (id INT DEFAULT nextval(\'facturacion.migrations_id_seq\'::regclass) NOT NULL, migration VARCHAR(191) NOT NULL, batch INT NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.municipalities (id BIGINT DEFAULT nextval(\'facturacion.municipalities_id_seq\'::regclass) NOT NULL, department_id BIGINT NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, codefacturador BIGINT DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_6F2BFCE6AE80F5DF ON facturacion.municipalities (department_id)');
        $this->addSql('CREATE TABLE facturacion.password_resets (email VARCHAR(191) NOT NULL, token VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL)');
        $this->addSql('CREATE INDEX password_resets_email_index ON facturacion.password_resets (email)');
        $this->addSql('CREATE TABLE facturacion.payment_forms (id BIGINT DEFAULT nextval(\'facturacion.payment_forms_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.payment_methods (id BIGINT DEFAULT nextval(\'facturacion.payment_methods_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.payroll_periods (id BIGINT DEFAULT nextval(\'facturacion.payroll_periods_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.payroll_type_document_identifications (id BIGINT DEFAULT nextval(\'facturacion.payroll_type_document_identifications_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.prepaid_payment_types (id BIGINT DEFAULT nextval(\'facturacion.prepaid_payment_types_id_seq\'::regclass) NOT NULL, name VARCHAR(100) NOT NULL, code VARCHAR(5) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.received_documents (id BIGINT DEFAULT nextval(\'facturacion.received_documents_id_seq\'::regclass) NOT NULL, identification_number BIGINT NOT NULL, dv CHAR(1) NOT NULL, name_seller VARCHAR(255) NOT NULL, state_document_id INT DEFAULT 0 NOT NULL, type_document_id BIGINT NOT NULL, customer VARCHAR(15) NOT NULL, prefix CHAR(191) DEFAULT NULL, number VARCHAR(191) NOT NULL, xml VARCHAR(191) DEFAULT NULL, cufe VARCHAR(191) DEFAULT NULL, date_issue TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, sale DOUBLE PRECISION NOT NULL, subtotal DOUBLE PRECISION NOT NULL, total DOUBLE PRECISION NOT NULL, total_discount DOUBLE PRECISION NOT NULL, total_tax DOUBLE PRECISION NOT NULL, ambient_id INT NOT NULL, pdf VARCHAR(191) DEFAULT NULL, acu_recibo BOOLEAN DEFAULT false NOT NULL, rec_bienes BOOLEAN DEFAULT false NOT NULL, aceptacion BOOLEAN DEFAULT false NOT NULL, rechazo BOOLEAN DEFAULT false NOT NULL, deleted_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, cude_acu_recibo VARCHAR(191) DEFAULT NULL, payload_acu_recibo JSON DEFAULT NULL, cude_rec_bienes VARCHAR(191) DEFAULT NULL, payload_rec_bienes JSON DEFAULT NULL, cude_aceptacion VARCHAR(191) DEFAULT NULL, payload_aceptacion JSON DEFAULT NULL, cude_rechazo VARCHAR(191) DEFAULT NULL, payload_rechazo JSON DEFAULT NULL, customer_name VARCHAR(255) DEFAULT NULL, request_api JSON DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX received_documents_prefix_index ON facturacion.received_documents (prefix)');
        $this->addSql('CREATE INDEX received_documents_number_index ON facturacion.received_documents (number)');
        $this->addSql('CREATE INDEX received_documents_type_document_id_index ON facturacion.received_documents (type_document_id)');
        $this->addSql('CREATE INDEX received_documents_cufe_index ON facturacion.received_documents (cufe)');
        $this->addSql('CREATE INDEX received_documents_identification_number_index ON facturacion.received_documents (identification_number)');
        $this->addSql('CREATE INDEX received_documents_customer_index ON facturacion.received_documents (customer)');
        $this->addSql('CREATE INDEX received_documents_date_issue_index ON facturacion.received_documents (date_issue)');
        $this->addSql('CREATE TABLE facturacion.reference_prices (id BIGINT DEFAULT nextval(\'facturacion.reference_prices_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.resolutions (id BIGINT DEFAULT nextval(\'facturacion.resolutions_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, type_document_id BIGINT NOT NULL, prefix CHAR(4) DEFAULT NULL, resolution VARCHAR(191) DEFAULT NULL, resolution_date DATE DEFAULT NULL, technical_key VARCHAR(191) DEFAULT NULL, "from" BIGINT NOT NULL, "to" BIGINT NOT NULL, date_from DATE DEFAULT NULL, date_to DATE DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, type_environment_id BIGINT DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_AC9FCA0BC6FD1300 ON facturacion.resolutions (type_environment_id)');
        $this->addSql('CREATE INDEX IDX_AC9FCA0B979B1AD6 ON facturacion.resolutions (company_id)');
        $this->addSql('CREATE INDEX IDX_AC9FCA0B8826AFA6 ON facturacion.resolutions (type_document_id)');
        $this->addSql('CREATE TABLE facturacion.rips_appointments (id BIGINT DEFAULT nextval(\'facturacion.rips_appointments_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, patient_id BIGINT NOT NULL, user_id BIGINT NOT NULL, "time" VARCHAR(191) NOT NULL, date DATE NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_58051B8D6B899279 ON facturacion.rips_appointments (patient_id)');
        $this->addSql('CREATE INDEX IDX_58051B8D979B1AD6 ON facturacion.rips_appointments (company_id)');
        $this->addSql('CREATE INDEX IDX_58051B8DA76ED395 ON facturacion.rips_appointments (user_id)');
        $this->addSql('COMMENT ON COLUMN facturacion.rips_appointments.user_id IS \'debe poseer codigo de prestador\'');
        $this->addSql('CREATE TABLE facturacion.rips_care_modalities (id BIGINT DEFAULT nextval(\'facturacion.rips_care_modalities_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_care_modalities_code_unique ON facturacion.rips_care_modalities (code)');
        $this->addSql('CREATE TABLE facturacion.rips_cies (id BIGINT DEFAULT nextval(\'facturacion.rips_cies_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, description TEXT DEFAULT NULL, is_enabled VARCHAR(191) NOT NULL, extra TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_cies_code_unique ON facturacion.rips_cies (code)');
        $this->addSql('CREATE TABLE facturacion.rips_collection_concepts (id BIGINT DEFAULT nextval(\'facturacion.rips_collection_concepts_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, description TEXT DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_collection_concepts_code_unique ON facturacion.rips_collection_concepts (code)');
        $this->addSql('CREATE TABLE facturacion.rips_configurations (id BIGINT DEFAULT nextval(\'facturacion.rips_configurations_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, type_document_identification_id BIGINT NOT NULL, url VARCHAR(191) NOT NULL, number_identification VARCHAR(191) NOT NULL, password VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_6C8FF61B979B1AD6 ON facturacion.rips_configurations (company_id)');
        $this->addSql('CREATE INDEX IDX_6C8FF61B258A6E21 ON facturacion.rips_configurations (type_document_identification_id)');
        $this->addSql('CREATE TABLE facturacion.rips_consultation_purposes (id BIGINT DEFAULT nextval(\'facturacion.rips_consultation_purposes_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_consultation_purposes_code_unique ON facturacion.rips_consultation_purposes (code)');
        $this->addSql('CREATE TABLE facturacion.rips_documents (id BIGINT DEFAULT nextval(\'facturacion.rips_documents_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, appointment_id BIGINT NOT NULL, invoice_number VARCHAR(191) DEFAULT NULL, note_type VARCHAR(191) DEFAULT NULL, note_number VARCHAR(191) DEFAULT NULL, xml_filename VARCHAR(191) DEFAULT NULL, services JSON NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, request_api JSON DEFAULT NULL, response_api JSON DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_62E8E43979B1AD6 ON facturacion.rips_documents (company_id)');
        $this->addSql('CREATE INDEX IDX_62E8E43E5B533F9 ON facturacion.rips_documents (appointment_id)');
        $this->addSql('COMMENT ON COLUMN facturacion.rips_documents.appointment_id IS \'transaccion y usuario\'');
        $this->addSql('COMMENT ON COLUMN facturacion.rips_documents.invoice_number IS \'numFactura\'');
        $this->addSql('COMMENT ON COLUMN facturacion.rips_documents.note_type IS \'tipoNota\'');
        $this->addSql('COMMENT ON COLUMN facturacion.rips_documents.note_number IS \'numNota\'');
        $this->addSql('COMMENT ON COLUMN facturacion.rips_documents.xml_filename IS \'xmlFevFile\'');
        $this->addSql('COMMENT ON COLUMN facturacion.rips_documents.services IS \'servicios\'');
        $this->addSql('CREATE TABLE facturacion.rips_external_causes (id BIGINT DEFAULT nextval(\'facturacion.rips_external_causes_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_external_causes_code_unique ON facturacion.rips_external_causes (code)');
        $this->addSql('CREATE TABLE facturacion.rips_genders (id BIGINT DEFAULT nextval(\'facturacion.rips_genders_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_genders_code_unique ON facturacion.rips_genders (code)');
        $this->addSql('CREATE TABLE facturacion.rips_main_diagnosis_types (id BIGINT DEFAULT nextval(\'facturacion.rips_main_diagnosis_types_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_main_diagnosis_types_code_unique ON facturacion.rips_main_diagnosis_types (code)');
        $this->addSql('CREATE TABLE facturacion.rips_other_services (id BIGINT DEFAULT nextval(\'facturacion.rips_other_services_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_other_services_code_unique ON facturacion.rips_other_services (code)');
        $this->addSql('CREATE TABLE facturacion.rips_patients (id BIGINT DEFAULT nextval(\'facturacion.rips_patients_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, type_document_identification_id BIGINT NOT NULL, name VARCHAR(191) NOT NULL, last_name VARCHAR(191) NOT NULL, email VARCHAR(191) DEFAULT NULL, document_number VARCHAR(191) NOT NULL, rips_user_type_id BIGINT DEFAULT NULL, birth_date DATE DEFAULT NULL, rips_gender_id BIGINT DEFAULT NULL, country_code VARCHAR(191) DEFAULT \'170\', municipality_id BIGINT DEFAULT NULL, rips_zone_id BIGINT DEFAULT NULL, incapacity VARCHAR(191) DEFAULT \'NO\', created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_63F4884A979B1AD6 ON facturacion.rips_patients (company_id)');
        $this->addSql('CREATE INDEX IDX_63F4884A258A6E21 ON facturacion.rips_patients (type_document_identification_id)');
        $this->addSql('CREATE INDEX IDX_63F4884AC561D6D0 ON facturacion.rips_patients (rips_user_type_id)');
        $this->addSql('CREATE INDEX IDX_63F4884AB9480214 ON facturacion.rips_patients (rips_gender_id)');
        $this->addSql('CREATE INDEX IDX_63F4884AAE6F181C ON facturacion.rips_patients (municipality_id)');
        $this->addSql('CREATE INDEX IDX_63F4884A291C0A8E ON facturacion.rips_patients (rips_zone_id)');
        $this->addSql('CREATE TABLE facturacion.rips_procedure_codes (id BIGINT DEFAULT nextval(\'facturacion.rips_procedure_codes_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, description TEXT DEFAULT NULL, is_enabled VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_procedure_codes_code_unique ON facturacion.rips_procedure_codes (code)');
        $this->addSql('CREATE TABLE facturacion.rips_service_groups (id BIGINT DEFAULT nextval(\'facturacion.rips_service_groups_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_service_groups_code_unique ON facturacion.rips_service_groups (code)');
        $this->addSql('CREATE TABLE facturacion.rips_service_providers (id BIGINT DEFAULT nextval(\'facturacion.rips_service_providers_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, document_type_id BIGINT NOT NULL, name VARCHAR(191) NOT NULL, email VARCHAR(191) NOT NULL, code VARCHAR(12) NOT NULL, document_number VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_service_providers_document_number_unique ON facturacion.rips_service_providers (document_number)');
        $this->addSql('CREATE UNIQUE INDEX rips_service_providers_code_unique ON facturacion.rips_service_providers (code)');
        $this->addSql('CREATE UNIQUE INDEX rips_service_providers_email_unique ON facturacion.rips_service_providers (email)');
        $this->addSql('CREATE INDEX IDX_9C6DABF4979B1AD6 ON facturacion.rips_service_providers (company_id)');
        $this->addSql('CREATE INDEX IDX_9C6DABF461232A4F ON facturacion.rips_service_providers (document_type_id)');
        $this->addSql('CREATE TABLE facturacion.rips_services (id BIGINT DEFAULT nextval(\'facturacion.rips_services_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, description TEXT DEFAULT NULL, is_enabled VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_services_code_unique ON facturacion.rips_services (code)');
        $this->addSql('CREATE TABLE facturacion.rips_user_entry_routes (id BIGINT DEFAULT nextval(\'facturacion.rips_user_entry_routes_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_user_entry_routes_code_unique ON facturacion.rips_user_entry_routes (code)');
        $this->addSql('CREATE TABLE facturacion.rips_user_types (id BIGINT DEFAULT nextval(\'facturacion.rips_user_types_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_user_types_code_unique ON facturacion.rips_user_types (code)');
        $this->addSql('CREATE TABLE facturacion.rips_zones (id BIGINT DEFAULT nextval(\'facturacion.rips_zones_id_seq\'::regclass) NOT NULL, code VARCHAR(191) NOT NULL, name TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX rips_zones_code_unique ON facturacion.rips_zones (code)');
        $this->addSql('CREATE TABLE facturacion.sends (id BIGINT DEFAULT nextval(\'facturacion.sends_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, type_document_id BIGINT NOT NULL, year INT NOT NULL, next_consecutive BIGINT DEFAULT 1 NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX sends_company_id_type_document_id_year_unique ON facturacion.sends (company_id, type_document_id, year)');
        $this->addSql('CREATE INDEX IDX_C9CD1B298826AFA6 ON facturacion.sends (type_document_id)');
        $this->addSql('CREATE INDEX IDX_C9CD1B29979B1AD6 ON facturacion.sends (company_id)');
        $this->addSql('CREATE TABLE facturacion.software (id BIGINT DEFAULT nextval(\'facturacion.software_id_seq\'::regclass) NOT NULL, company_id BIGINT NOT NULL, identifier VARCHAR(191) NOT NULL, pin VARCHAR(191) NOT NULL, url VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, identifier_payroll VARCHAR(191) NOT NULL, pin_payroll VARCHAR(191) NOT NULL, url_payroll VARCHAR(191) NOT NULL, identifier_eqdocs VARCHAR(191) NOT NULL, pin_eqdocs VARCHAR(191) NOT NULL, url_eqdocs VARCHAR(191) NOT NULL, url_support_document VARCHAR(191) DEFAULT \'https://vpfe-hab.dian.gov.co/WcfDianCustomerServices.svc\', identifier_support_document VARCHAR(191) DEFAULT NULL, pin_support_document VARCHAR(191) DEFAULT NULL, url_event VARCHAR(191) DEFAULT \'https://vpfe-hab.dian.gov.co/WcfDianCustomerServices.svc\', PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_4A5B2361979B1AD6 ON facturacion.software (company_id)');
        $this->addSql('CREATE TABLE facturacion.sub_type_workers (id BIGINT DEFAULT nextval(\'facturacion.sub_type_workers_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.taxes (id BIGINT DEFAULT nextval(\'facturacion.taxes_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, description VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_contracts (id BIGINT DEFAULT nextval(\'facturacion.type_contracts_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_currencies (id BIGINT DEFAULT nextval(\'facturacion.type_currencies_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_disabilities (id BIGINT DEFAULT nextval(\'facturacion.type_disabilities_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_discounts (id BIGINT DEFAULT nextval(\'facturacion.type_discounts_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_document_identifications (id BIGINT DEFAULT nextval(\'facturacion.type_document_identifications_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, code_rips VARCHAR(2) DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_documents (id BIGINT DEFAULT nextval(\'facturacion.type_documents_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) DEFAULT NULL, cufe_algorithm CHAR(191) DEFAULT NULL, prefix CHAR(191) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_environments (id BIGINT DEFAULT nextval(\'facturacion.type_environments_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_generation_transmitions (id BIGINT DEFAULT nextval(\'facturacion.type_generation_transmitions_id_seq\'::regclass) NOT NULL, name VARCHAR(100) NOT NULL, code VARCHAR(5) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_item_identifications (id BIGINT DEFAULT nextval(\'facturacion.type_item_identifications_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, code_agency CHAR(191) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_law_deductions (id BIGINT DEFAULT nextval(\'facturacion.type_law_deductions_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, percentage DOUBLE PRECISION NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_liabilities (id BIGINT DEFAULT nextval(\'facturacion.type_liabilities_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_operations (id BIGINT DEFAULT nextval(\'facturacion.type_operations_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_organizations (id BIGINT DEFAULT nextval(\'facturacion.type_organizations_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_overtime_surcharges (id BIGINT DEFAULT nextval(\'facturacion.type_overtime_surcharges_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, percentage DOUBLE PRECISION NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_payroll_adjust_notes (id BIGINT DEFAULT nextval(\'facturacion.type_payroll_adjust_notes_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_plans (id BIGINT NOT NULL, name VARCHAR(191) NOT NULL, qty_docs_invoice BIGINT DEFAULT 0 NOT NULL, qty_docs_payroll BIGINT DEFAULT 0 NOT NULL, period BIGINT DEFAULT 0 NOT NULL, state BOOLEAN DEFAULT true NOT NULL, observations VARCHAR(191) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, qty_docs_radian BIGINT DEFAULT 0 NOT NULL, qty_docs_ds BIGINT DEFAULT 0 NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX type_plans_name_unique ON facturacion.type_plans (name)');
        $this->addSql('CREATE UNIQUE INDEX type_plans_id_unique ON facturacion.type_plans (id)');
        $this->addSql('CREATE TABLE facturacion.type_regimes (id BIGINT DEFAULT nextval(\'facturacion.type_regimes_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_rejections (id BIGINT DEFAULT nextval(\'facturacion.type_rejections_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_spds (id BIGINT DEFAULT nextval(\'facturacion.type_spds_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.type_workers (id BIGINT DEFAULT nextval(\'facturacion.type_workers_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.unit_measures (id BIGINT DEFAULT nextval(\'facturacion.unit_measures_id_seq\'::regclass) NOT NULL, name VARCHAR(191) NOT NULL, code CHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE TABLE facturacion.users (id BIGINT DEFAULT nextval(\'facturacion.users_id_seq\'::regclass) NOT NULL, name VARCHAR(255) NOT NULL, email VARCHAR(191) NOT NULL, email_verified_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, password VARCHAR(191) NOT NULL, api_token VARCHAR(80) DEFAULT NULL, remember_token VARCHAR(100) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, id_administrator BIGINT DEFAULT NULL, mail_host VARCHAR(191) DEFAULT \'\', mail_port VARCHAR(191) DEFAULT \'\', mail_username VARCHAR(191) DEFAULT \'\', mail_password VARCHAR(191) DEFAULT \'\', mail_encryption VARCHAR(191) DEFAULT \'\', status BOOLEAN DEFAULT false NOT NULL, can_rips BOOLEAN DEFAULT false NOT NULL, can_health BOOLEAN DEFAULT false NOT NULL, code_service_provider VARCHAR(191) DEFAULT NULL, document_number VARCHAR(191) DEFAULT NULL, document_type_id BIGINT DEFAULT NULL, url_fevrips VARCHAR(191) DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX users_email_unique ON facturacion.users (email)');
        $this->addSql('CREATE UNIQUE INDEX users_api_token_unique ON facturacion.users (api_token)');
        $this->addSql('CREATE INDEX IDX_2332BCFC61232A4F ON facturacion.users (document_type_id)');
        $this->addSql('CREATE INDEX IDX_2332BCFCE6F7D734 ON facturacion.users (id_administrator)');
        $this->addSql('CREATE TABLE facturacion.whatsapp_configs (id BIGINT DEFAULT nextval(\'facturacion.whatsapp_configs_id_seq\'::regclass) NOT NULL, user_id BIGINT NOT NULL, url_whatsapp VARCHAR(191) DEFAULT NULL, token_whatsapp VARCHAR(191) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE INDEX IDX_6B66A797A76ED395 ON facturacion.whatsapp_configs (user_id)');
        $this->addSql('ALTER TABLE facturacion.certificates ADD CONSTRAINT certificates_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_environment_id_foreign FOREIGN KEY (type_environment_id) REFERENCES facturacion.type_environments (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_operation_id_foreign FOREIGN KEY (type_operation_id) REFERENCES facturacion.type_operations (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_document_identification_id_foreign FOREIGN KEY (type_document_identification_id) REFERENCES facturacion.type_document_identifications (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_country_id_foreign FOREIGN KEY (country_id) REFERENCES facturacion.countries (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_currency_id_foreign FOREIGN KEY (type_currency_id) REFERENCES facturacion.type_currencies (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_organization_id_foreign FOREIGN KEY (type_organization_id) REFERENCES facturacion.type_organizations (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_regime_id_foreign FOREIGN KEY (type_regime_id) REFERENCES facturacion.type_regimes (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_liability_id_foreign FOREIGN KEY (type_liability_id) REFERENCES facturacion.type_liabilities (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_municipality_id_foreign FOREIGN KEY (municipality_id) REFERENCES facturacion.municipalities (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_event_type_environment_id_foreign FOREIGN KEY (event_type_environment_id) REFERENCES facturacion.type_environments (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_support_document_type_environment_id_foreign FOREIGN KEY (support_document_type_environment_id) REFERENCES facturacion.type_environments (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_plan2_id_foreign FOREIGN KEY (type_plan2_id) REFERENCES facturacion.type_plans (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_user_id_foreign FOREIGN KEY (user_id) REFERENCES facturacion.users (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_language_id_foreign FOREIGN KEY (language_id) REFERENCES facturacion.languages (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_tax_id_foreign FOREIGN KEY (tax_id) REFERENCES facturacion.taxes (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_payroll_type_environment_id_foreign FOREIGN KEY (payroll_type_environment_id) REFERENCES facturacion.type_environments (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_plan_id_foreign FOREIGN KEY (type_plan_id) REFERENCES facturacion.type_plans (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_plan4_id_foreign FOREIGN KEY (type_plan4_id) REFERENCES facturacion.type_plans (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.companies ADD CONSTRAINT companies_type_plan3_id_foreign FOREIGN KEY (type_plan3_id) REFERENCES facturacion.type_plans (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.company_user ADD CONSTRAINT company_user_user_id_foreign FOREIGN KEY (user_id) REFERENCES facturacion.users (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.company_user ADD CONSTRAINT company_user_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.customers ADD CONSTRAINT customers_companies_id_foreign FOREIGN KEY (companies_id) REFERENCES facturacion.companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.departments ADD CONSTRAINT departments_country_id_foreign FOREIGN KEY (country_id) REFERENCES facturacion.countries (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.document_payrolls ADD CONSTRAINT document_payrolls_type_document_id_foreign FOREIGN KEY (type_document_id) REFERENCES facturacion.type_documents (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.documents ADD CONSTRAINT documents_type_document_id_foreign FOREIGN KEY (type_document_id) REFERENCES facturacion.type_documents (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.items ADD CONSTRAINT items_companies_id_foreign FOREIGN KEY (companies_id) REFERENCES facturacion.companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.logs ADD CONSTRAINT logs_user_id_foreign FOREIGN KEY (user_id) REFERENCES facturacion.users (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.municipalities ADD CONSTRAINT municipalities_department_id_foreign FOREIGN KEY (department_id) REFERENCES facturacion.departments (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.received_documents ADD CONSTRAINT received_documents_type_document_id_foreign FOREIGN KEY (type_document_id) REFERENCES facturacion.type_documents (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.resolutions ADD CONSTRAINT resolutions_type_environment_id_foreign FOREIGN KEY (type_environment_id) REFERENCES facturacion.type_environments (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.resolutions ADD CONSTRAINT resolutions_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.resolutions ADD CONSTRAINT resolutions_type_document_id_foreign FOREIGN KEY (type_document_id) REFERENCES facturacion.type_documents (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_appointments ADD CONSTRAINT rips_appointments_patient_id_foreign FOREIGN KEY (patient_id) REFERENCES facturacion.rips_patients (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_appointments ADD CONSTRAINT rips_appointments_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_appointments ADD CONSTRAINT rips_appointments_user_id_foreign FOREIGN KEY (user_id) REFERENCES facturacion.users (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_configurations ADD CONSTRAINT rips_configurations_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_configurations ADD CONSTRAINT rips_configurations_type_document_identification_id_foreign FOREIGN KEY (type_document_identification_id) REFERENCES facturacion.type_document_identifications (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_documents ADD CONSTRAINT rips_documents_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_documents ADD CONSTRAINT rips_documents_appointment_id_foreign FOREIGN KEY (appointment_id) REFERENCES facturacion.rips_appointments (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_patients ADD CONSTRAINT rips_patients_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_patients ADD CONSTRAINT rips_patients_type_document_identification_id_foreign FOREIGN KEY (type_document_identification_id) REFERENCES facturacion.type_document_identifications (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_patients ADD CONSTRAINT rips_patients_rips_user_type_id_foreign FOREIGN KEY (rips_user_type_id) REFERENCES facturacion.rips_user_types (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_patients ADD CONSTRAINT rips_patients_rips_gender_id_foreign FOREIGN KEY (rips_gender_id) REFERENCES facturacion.rips_genders (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_patients ADD CONSTRAINT rips_patients_municipality_id_foreign FOREIGN KEY (municipality_id) REFERENCES facturacion.municipalities (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_patients ADD CONSTRAINT rips_patients_rips_zone_id_foreign FOREIGN KEY (rips_zone_id) REFERENCES facturacion.rips_zones (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_service_providers ADD CONSTRAINT rips_service_providers_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.rips_service_providers ADD CONSTRAINT rips_service_providers_document_type_id_foreign FOREIGN KEY (document_type_id) REFERENCES facturacion.type_document_identifications (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.sends ADD CONSTRAINT sends_type_document_id_foreign FOREIGN KEY (type_document_id) REFERENCES facturacion.type_documents (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.sends ADD CONSTRAINT sends_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.software ADD CONSTRAINT software_company_id_foreign FOREIGN KEY (company_id) REFERENCES facturacion.companies (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.users ADD CONSTRAINT users_document_type_id_foreign FOREIGN KEY (document_type_id) REFERENCES facturacion.health_type_document_identifications (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.users ADD CONSTRAINT users_id_administrator_foreign FOREIGN KEY (id_administrator) REFERENCES facturacion.administrators (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE facturacion.whatsapp_configs ADD CONSTRAINT whatsapp_configs_user_id_foreign FOREIGN KEY (user_id) REFERENCES facturacion.users (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE');
    }
}
