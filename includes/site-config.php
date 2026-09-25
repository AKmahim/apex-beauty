<?php

declare(strict_types=1);

// Single source of truth for business identity data used in the footer,
// contact touchpoints, and schema.org structured data (Organization /
// MedicalClinic / Physician) across every page.

const APEX_BUSINESS_NAME = 'Apex Beauty';
const APEX_BUSINESS_LEGAL_NAME = 'Apex Beauty, Europa Niederlassung';
const APEX_ADDRESS_STREET = 'Landstraße 35a';
const APEX_ADDRESS_CITY = 'Linz';
const APEX_ADDRESS_POSTAL_CODE = '4020';
const APEX_ADDRESS_COUNTRY = 'AT';
const APEX_ADDRESS_COUNTRY_NAME = 'Austria';
const APEX_ADDRESS_MAPS_LINK = 'https://www.google.com/maps/search/?api=1&query=Landstra%C3%9Fe+35a%2C+4020+Linz%2C+Austria';

const APEX_WHATSAPP_DISPLAY = '+43 664 199 9 199';
const APEX_WHATSAPP_E164 = '+436641999199';
const APEX_WHATSAPP_LINK = 'https://wa.me/436641999199';

const APEX_PHYSICIAN_NAME = 'Dr. Huseyin Burhan';
const APEX_PHYSICIAN_PHONE_DISPLAY = '+1 737 395 2268';
const APEX_PHYSICIAN_PHONE_E164 = '+17373952268';
const APEX_PHYSICIAN_COUNTRY_NAME = 'USA';

const APEX_SITE_URL = 'https://my.apexbeauty.at';

// Statutory Impressum fields (ECG section 5, Mediengesetz section 25). These
// are deliberately blank: they are company-register facts nobody should guess.
// Fill in what applies and the row appears on /impressum; leave a field empty
// and its row is not printed at all. An Austrian trader site is required to
// publish the register number, the register court, the VAT ID, the chamber
// membership and the supervising trade authority, so these should not stay
// empty for long.
const APEX_IMPRESSUM_EMAIL = 'privacy@apexbeauty.at';
const APEX_IMPRESSUM_PURPOSE = '';
const APEX_IMPRESSUM_MANAGEMENT = '';
const APEX_IMPRESSUM_COMPANY_REGISTER = '';
const APEX_IMPRESSUM_REGISTER_COURT = '';
const APEX_IMPRESSUM_VAT_ID = '';
const APEX_IMPRESSUM_CHAMBER = '';
const APEX_IMPRESSUM_AUTHORITY = '';
const APEX_IMPRESSUM_PROFESSIONAL_LAW = '';
