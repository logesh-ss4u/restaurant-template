#
# Inline relation fields. All other columns (and the child tables) are created
# from TCA by TYPO3 13.4 / 14.3.
#
CREATE TABLE tt_content (
    tx_restauranttemplate_bannerimagesbox int(11) unsigned DEFAULT '0' NOT NULL,
    tx_restauranttemplate_bannertitlesbox int(11) unsigned DEFAULT '0' NOT NULL,
    tx_restauranttemplate_businesscard int(11) unsigned DEFAULT '0' NOT NULL,
    tx_restauranttemplate_categoriesbox int(11) unsigned DEFAULT '0' NOT NULL,
    tx_restauranttemplate_clientsboxmain int(11) unsigned DEFAULT '0' NOT NULL,
    tx_restauranttemplate_portfolioitems int(11) unsigned DEFAULT '0' NOT NULL,
    tx_restauranttemplate_servicesbox int(11) unsigned DEFAULT '0' NOT NULL,
    tx_restauranttemplate_skillnamebox int(11) unsigned DEFAULT '0' NOT NULL
);

CREATE TABLE tx_restauranttemplate_bannerimagesbox (
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_bannertitlesbox (
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_businesscard (
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_categoriesbox (
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_categoriesitem (
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_clientsboxmain (
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_portfolioitems (
    tx_restauranttemplate_categoriesitem int(11) unsigned DEFAULT '0' NOT NULL,
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_servicesbox (
    tx_restauranttemplate_servicessubnamesbox int(11) unsigned DEFAULT '0' NOT NULL,
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_servicessubnamesbox (
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);

CREATE TABLE tx_restauranttemplate_skillnamebox (
    parentid int(11) unsigned DEFAULT '0' NOT NULL,
    parenttable varchar(255) DEFAULT '' NOT NULL,

    KEY parent (parentid, parenttable)
);
