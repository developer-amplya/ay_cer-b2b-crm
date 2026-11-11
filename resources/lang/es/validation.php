<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | such as the size rules. Feel free to tweak each of these messages.
    |
    */

    'accepted'             => ':attribute debe ser aceptado.',
    'active_url'           => ':attribute no es una URL válida.',
    'after'                => ':attribute debe ser una fecha posterior a :date.',
    'after_or_equal'       => ':attribute debe ser una fecha posterior o igual a :date.',
    'alpha'                => ':attribute sólo debe contener letras.',
    'alpha_dash'           => ':attribute sólo debe contener letras, números y guiones.',
    'alpha_num'            => ':attribute sólo debe contener letras y números.',
    'array'                => ':attribute debe ser un conjunto.',
    'before'               => ':attribute debe ser una fecha anterior a :date.',
    'before_or_equal'      => ':attribute debe ser una fecha anterior o igual a :date.',
    'between'              => [
        'numeric' => ':attribute tiene que estar entre :min - :max.',
        'file'    => ':attribute debe pesar entre :min - :max kilobytes.',
        'string'  => ':attribute tiene que tener entre :min - :max caracteres.',
        'array'   => ':attribute tiene que tener entre :min - :max ítems.',
    ],
    'boolean'              => 'El campo :attribute debe tener un valor verdadero o falso.',
    'confirmed'            => 'La confirmación de :attribute no coincide.',
    'date'                 => ':attribute no es una fecha válida.',
    'date_format'          => ':attribute no corresponde al formato :format.',
    'different'            => ':attribute y :other deben ser diferentes.',
    'digits'               => ':attribute debe tener :digits dígitos.',
    'digits_between'       => ':attribute debe tener entre :min y :max dígitos.',
    'dimensions'           => 'Las dimensiones de la imagen :attribute no son válidas.',
    'distinct'             => 'El campo :attribute contiene un valor duplicado.',
    'email'                => ':attribute no es un correo válido',
    'exists'               => ':attribute es inválido.',
    'file'                 => 'El campo :attribute debe ser un archivo.',
    'filled'               => 'El campo :attribute es obligatorio.',
    'image'                => ':attribute debe ser una imagen.',
    'in'                   => ':attribute es inválido.',
    'in_array'             => 'El campo :attribute no existe en :other.',
    'integer'              => ':attribute debe ser un número entero.',
    'ip'                   => ':attribute debe ser una dirección IP válida.',
    'json'                 => 'El campo :attribute debe tener una cadena JSON válida.',
    'max'                  => [
        'numeric' => ':attribute no debe ser mayor a :max.',
        'file'    => ':attribute no debe ser mayor que :max kilobytes.',
        'string'  => ':attribute no debe ser mayor que :max caracteres.',
        'array'   => ':attribute no debe tener más de :max elementos.',
    ],
    'mimes'                => ':attribute debe ser un archivo con formato: :values.',
    'mimetypes'            => ':attribute debe ser un archivo con formato: :values.',
    'min'                  => [
        'numeric' => 'El tamaño de :attribute debe ser de al menos :min.',
        'file'    => 'El tamaño de :attribute debe ser de al menos :min kilobytes.',
        'string'  => ':attribute debe contener al menos :min caracteres.',
        'array'   => ':attribute debe tener al menos :min elementos.',
    ],
    'not_in'               => ':attribute es inválido.',
    'numeric'              => ':attribute debe ser numérico.',
    'present'              => 'El campo :attribute debe estar presente.',
    'regex'                => 'El formato de :attribute es inválido.',
    'required'             => 'El campo :attribute es obligatorio.',
    'required_if'          => 'El campo :attribute es obligatorio cuando :other es :value.',
    'required_unless'      => 'El campo :attribute es obligatorio a menos que :other esté en :values.',
    'required_with'        => 'El campo :attribute es obligatorio cuando :values está presente.',
    'required_with_all'    => 'El campo :attribute es obligatorio cuando :values está presente.',
    'required_without'     => 'El campo :attribute es obligatorio cuando :values no está presente.',
    'required_without_all' => 'El campo :attribute es obligatorio cuando ninguno de :values estén presentes.',
    'same'                 => ':attribute y :other deben coincidir.',
    'size'                 => [
        'numeric' => 'El tamaño de :attribute debe ser :size.',
        'file'    => 'El tamaño de :attribute debe ser :size kilobytes.',
        'string'  => ':attribute debe contener :size caracteres.',
        'array'   => ':attribute debe contener :size elementos.',
    ],
    'string'               => 'El campo :attribute debe ser una cadena de caracteres.',
    'timezone'             => 'El :attribute debe ser una zona válida.',
    'unique'               => ':attribute ya ha sido registrado.',
    'uploaded'             => 'Subir :attribute ha fallado.',
    'url'                  => 'El formato :attribute es inválido.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom'               => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes'           => [
        'name'                  => 'nombre',
        'username'              => 'usuario',
        'email'                 => 'correo electrónico',
        'first_name'            => 'nombre',
        'last_name'             => 'apellido',
        'password'              => 'contraseña',
        'password_confirmation' => 'confirmación de la contraseña',
        'city'                  => 'ciudad',
        'country'               => 'país',
        'address'               => 'dirección',
        'phone'                 => 'teléfono',
        'mobile'                => 'móvil',
        'age'                   => 'edad',
        'sex'                   => 'sexo',
        'gender'                => 'género',
        'year'                  => 'año',
        'month'                 => 'mes',
        'day'                   => 'día',
        'hour'                  => 'hora',
        'minute'                => 'minuto',
        'second'                => 'segundo',
        'title'                 => 'título',
        'body'                  => 'contenido',
        'description'           => 'descripción',
        'excerpt'               => 'extracto',
        'date'                  => 'fecha',
        'time'                  => 'hora',
        'subject'               => 'asunto',
        'message'               => 'mensaje',

        //*********ARCHIVOS*********//
        //Formulario fpago
        'FP_DENO' => 'Denominación',
        'FP_NVT' => 'Nº de Vencimientos',
        'FP_CART' => 'A Cartera?',
        'FP_TIPO' => 'Tipo',
        'FP_DIAS' => 'Días',

        //Formulario tarifas
        'TP_DENO' => 'Denominación',

        //Formulario familias
        'FM_DENO' => 'Denominación',
        'FM_CME'  => '¿Comercio Electrónico?',
        //Formulario sectores
        'SC_DENO' => 'Denominación',

        //Formulario zonas
        'ZN_DENO' => 'Denominación',

        //Formulario clientes
        'CL_ZONA' => 'Zona',
        'CL_FPAG' => 'Forma Pago',
        'CL_VEN' => 'Vendedor',
        'CL_DENO' => 'Denominación',
        'CL_NOM' => 'Nombre Comercial',
        'CL_CIF' => 'CIF',
        'CL_DOM' => 'Domicilio',
        'CL_CDP' => 'Código Postal',
        'CL_POB' => 'Población',
        'CL_PROV' => 'Provincia',
        'CL_CDPA' => 'País',
        'CL_TEL' => 'Teléfonos',
        'CL_FAX' => 'Fax',
        'CL_TIPO' => 'Tipo',
        'CL_WEB' => 'Web',
        'CL_EMA' => 'Email',
        'CL_SAC' => 'Sector',
        'CL_SSA' => 'Actividad',
        //El código de la zona en gsBase se gestionan como 'l'
        'CL_ZONA' => 'Zona',
        'CL_OBS' => 'Observaciones',
        'CL_CCF' => 'Cuenta Contable Facturas',
        'CL_CCE' => 'Cuenta Contable Efectos',
        'CL_TARI' => 'Tarifa',
        //% gsBase ajusa 0's a la izquierda.
        'CL_FPAG' => 'Forma Pago',
        'CL_DTO' => '% Dto General',
        'CL_DTPP' => '% Dto Pronto Pago',
        'CL_BLQ' => 'Bloqueado',
        'CL_TIVA' => 'Tipo IVA',
        'CL_IBAN' => 'Cuenta Bancaria',
        'CL_FCR' => 'Fecha Creación',
        'CL_FUV' => 'Fecha Ult. Venta',
        //% gsBase ajusa 0's a la izquierda.
        'CL_VEN' => 'Vendedor',
        'CL_TRS' => 'Transportista',
        //Decimales positivos (2 dec)
        'CL_CRA' => 'Crédito Actual',
        'CL_LMC' => 'Límite Crédito',

        //Formulario Futuros clientes
        'FC_ZONA' => 'Zona',
        'FC_FPAG' => 'Forma Pago',
        'FC_VEN' => 'Vendedor',
        'FC_DENO' => 'Denominación',
        'FC_NOM' => 'Nombre Comercial',
        'FC_CIF' => 'CIF',
        'FC_DOM' => 'Domicilio',
        'FC_CDP' => 'Código Postal',
        'FC_POB' => 'Población',
        'FC_PROV' => 'Provincia',
        'FC_CDPA' => 'País',
        'FC_TEL' => 'Teléfonos',
        'FC_FAX' => 'Fax',
        'FC_TIPO' => 'Tipo',
        'FC_WEB' => 'Web',
        'FC_EMA' => 'Email',
        'FC_SAC' => 'Sector',
        'FC_SSA' => 'Actividad',
        //El código de la zona en gsBase se gestionan como 'l'
        'FC_ZONA' => 'Zona',
        'FC_OBS' => 'Observaciones',
        'FC_CCF' => 'Cuenta Contable Facturas',
        'FC_CCE' => 'Cuenta Contable Efectos',
        'FC_TARI' => 'Tarifa',
        //% gsBase ajusa 0's a la izquierda.
        'FC_FPAG' => 'Forma Pago',
        'FC_DTO' => '% Dto General',
        'FC_DTPP' => '% Dto Pronto Pago',
        'FC_BLQ' => 'Bloqueado',
        'FC_TIVA' => 'Tipo IVA',
        'FC_IBAN' => 'Cuenta Bancaria',
        'FC_FCR' => 'Fecha Creación',
        'FC_FUV' => 'Fecha Ult. Venta',
        //% gsBase ajusa 0's a la izquierda.
        'FC_VEN' => 'Vendedor',
        'FC_TRS' => 'Transportista',
        //Decimales positivos (2 dec)
        'FC_CRA' => 'Crédito Actual',
        'FC_LMC' => 'Límite Crédito',

        //Formulario proveedores
        //Definimos las validaciones de los campos
        'PR_DENO' => 'Denominación',
        'PR_CIF' => 'CIF',
        'PR_DOM' => 'Domicilio',
        'PR_CDP' => 'Código Postal',
        'PR_POB' => 'Población',
        'PR_PROV' => 'Provincia',
        'PR_CDPA' => 'País',
        'PR_TEL' => 'Teléfonos',
        'PR_FAX' => 'Fax',
        'PR_ACTI' => 'Actividad',
        'PR_FUC' => 'Fecha Última Compra',
        'PR_WEB' => 'Web',
        'PR_EMAI' => 'Email',
        'PR_CCF' => 'Cuenta Contable Facturas',
        'PR_CCE' => 'Cuenta Contable Efectos',
        'PR_TRS' => 'Transportista Usual',
        'PR_DEN' => 'Nº Días Entrega',
        'PR_IBAN' => 'Cuenta Bancaria',
        'PR_DTG' => '% Dto General',
        'PR_DPP' => '% Dto Pronto Pago',
        'PR_FPG' => 'Forma Pago',
        'PR_CAR' => 'Contactos y Cargos',
        'PR_OBS' => 'Observaciones',
        'PR_TIPO' => 'Tipo',
        'PR_BLQ' => 'Bloqueado',
        'PR_TIV' => 'Tipo IVA',

         //Formulario artículos
        'AR_GRP' => 'Grupo',
        'AR_FAM' => 'Familia',
        'AR_PRV' => 'Proveedor',
        'AR_DENO' => 'Denominación',
        'AR_REF' => 'Referencia',
        'AR_BAR' => 'Código Barras',
        'AR_PST' => 'Stock?',
        'AR_PTA' => 'Precio Tarifa',
        'AR_DTO' => 'Dto',
        'AR_PCO' => 'Precio Coste',
        'AR_PMC' => 'Precio Medio Coste',
        'AR_TIVA' => 'Tipo IVA',
        'AR_PVP' => 'PVP',
        'AR_WEB' => 'Sitio web para descripción detalle',
        'AR_CME' => '¿Comercio Electrónico',
        'AR_DSL' => 'Descripción Extendida',
        'AR_UES' => 'Nº Unidades Escandallo',
        'AR_VERI' => 'Verificado',

        //Formulario almacenes
        'AM_DENO' => 'Denominación',
        'AM_CAJA' => 'Caja',
        'AM_BCO' => 'Banco',

        //Formulario bancos
        'BA_TIPO' => 'Tipo',
        'BA_DENO' => 'Denominación',
        'BA_DOM' => 'Domicilio',
        'BA_CDP' => 'Código Postal',
        'BA_POB' => 'Población',
        'BA_PROV' => 'Provincia',
        'BA_TEL' => 'Teléfono',
        'BA_FAX' => 'Fax',
        'BA_EMA' => 'Email',
        'BA_IBAN' => 'Cuenta Bancaria',
        'BA_RIES' => 'Riesgo',
        'BA_TIPO' => 'Tipo',
        'BA_OBS' => 'Observaciones',

        //Formulario vendedores
        'VD_DENO' => 'Nombre vendedor',
        'VD_CDP' => 'Código Postal',
        'VD_POB' => 'Población',
        'VD_TEL' => 'Teléfono',
        'VD_EMA' => 'E-mail',
        'VD_OBS' => 'Observaciones',
        'VD_DOM' => 'Domicilio',
        'VD_PROV' => 'Provincia',
        'VD_FAX' => 'Fax',
        'VD_CIF' => 'CIF/DNI',
        'VD_ALM' => 'Almacén',
        'VD_DED' => 'Departamento',
        //*********ARCHIVOS*********//


        //*********COMPRAS*********//
        'PP_CPR' => 'Proveedor',
        'PP_FEC' => 'Fecha',
        'PP_ALM' => 'Almacén',
        'PP_FP' => 'Forma Pago',
        'PP_EST' => 'Estado',
        'PP_FSV' => 'Fecha Servir',
        'PP_PDP' => 'Pedido Por',
        'PP_NRF' => 'Referencia',
        'PP_TRS' => 'Transportista',
        'PP_CTR' => 'Coste Transporte',
        'PP_DTG' => '%Dto General',
        'PP_DTP' => '%Dto P.Pago',
        'PP_PGF' => 'PP_PGF',
        'PP_GFIN' => 'Gastos Financieros',
        'PP_OBS' => 'Observaciones',

        'AC_CPR' => 'Proveedor',
        'AC_FEC' => 'Fecha',
        'AC_ALM' => 'Almacén',
        'AC_FP' => 'Forma Pago',
        'AC_NPD' => 'Nº Pedido Prov',
        'AC_SUA' => 'Su Nº Albarán',
        'AC_REF' => 'Referencia',
        'AC_TRS' => 'Transportista',
        'AC_PES' => 'Peso',
        'AC_CTR' => 'Coste Transporte',
        'AC_DTG' => '%Dto General',
        'AC_DTP' => '%Dto P.Pago',
        'AC_PGF' => 'AC_PGF',
        'AC_GFIN' => 'Gastos Financieros',
        'AC_OBS' => 'Observaciones',


        'FR_CPR' => 'Proveedor',
        'FR_FEC' => 'Fecha',
        'FR_ALM' => 'Almacén',
        'FR_FP' => 'Forma Pago',
        //*********COMPRAS*********//


        //*********VENTAS*********//
        'PD_CCL' => 'Cliente',
        'PD_VD' => 'Vendedor',
        'PD_FEC' => 'Fecha',
        'PD_ALM' => 'Almacén',
        'PD_FP' => 'Forma Pago',
        'PD_EST' => 'Estado',
        'PD_PRE' => 'Nº Presupuesto',
        'AV_REF' => 'Referencia',
        'AV_RET' => 'Retirado por',
        'PD_DEL' => 'Delegación',
        'PD_TRS' => 'Transportista',
        'PD_DTG' => '%Dto General',
        'PD_DTP' => '%Dto P.Pago',
        'PD_PGF' => 'PD_PGF',
        'PD_GFIN' => 'Gastos Financieros',
        'PD_CTR' => 'Coste Transporte',
        'PD_DSC' => 'Descripción',
        'PD_OBS' => 'Observaciones',


        //Formulario alb-venta
        'AV_CCL' => 'Cliente',
        'AV_FEC' => 'Fecha',
        'AV_VD' => 'Vendedor',
        'AV_ALM' => 'Almacen',
        'AV_TIP' => 'Tipo',
        'AV_FP' => 'Forma de Pago',
        'AV_NPD' => 'Nº Pedido',
        'AV_REF' => 'Referencia',
        'AV_RET' => 'Retirado por',
        'AV_DEL' => 'Delegación',
        'AV_TRS' => 'Transportista',
        'AV_PAQ' => 'Paquetes',
        'AV_PES' => 'Peso',
        'AV_DTG' => '%Dto General',
        'AV_DTP' => '%Dto P.Pago',
        'AV_PGF' => 'Gastos Financieros',
        'AV_GFIN' => 'Gastos Financieros',
        'AV_CTR' => 'Coste Transporte',
        'AV_OBS' => 'Observaciones',

        //Facturas emitidas
        'FE_CCL' => 'Cliente',
        'FE_VD' => 'Vendedor',
        'FE_FEC' => 'Fecha',
        'FE_ALM' => 'Almacén',
        'FE_FP' => 'Forma Cobro',
        //*********VENTAS*********//


        //*********ALMACEN*********//

        //*********ALMACEN*********//

        //*********TESORERIA*********//
        //Formulario Cartera Cobros
        'CB_CCL' => 'Cliente',
        'CB_VD' => 'Vendedor',
        'CB_FEC' => 'Fecha Cobro',
        'CB_TIPO' => 'Tipo',
        'CB_EST' => 'Estado Cobro',
        'CB_VTO' => 'Fecha Vencimiento',
        'CB_DTO' => 'Nº Documento',
        'CB_BAO' => 'Banco Origen Documento Cliente',
        'CB_IMPO' => 'Importe Cobro',
        'CB_NRM' => 'Nº Remesa',
        'CB_FREM' => 'Fecha Remesa',
        'CB_BAN' => 'Banco Remesa',
        'CB_GAS' => 'Gastos Devolución',
        'CB_FDV' => 'Fecha Devolución',
        'CB_OBS' => 'Observaciones',

        //Formulario remesas coboros
        'RM_BCO' => 'Banco',
        'RM_FEC' => 'Fecha Remesa',
        'RM_TIPO' => 'Tipo',
        'RM_GFIN' => 'Gastos Financieros',
        'RM_TTT' => 'Total Remesa',

        //Formulario cartera pagos
        'PG_CPR' => 'Proveedor',
        'PG_FEC' => 'Fecha Emisión',
        'PG_TIPO' => 'Tipo',
        'PG_EST' => 'Estado Pago',
        'PG_BAN' => 'Banco',
        'PG_VTO' => 'Fecha Vencimiento',
        'PG_DTO' => 'Nº Documento',
        'PG_TIPO' => 'Tipo',
        'PG_IMPO' => 'Importe Pago',

        //*********TESORERIA*********//
        'RP_ALMG' => 'Almacén Generación Pedidos',

        //******** CRM *********//

        //Formulario de Llamadas
        'LL_CCL' => 'Cliente',
        'LL_FEC' => 'Fecha',
        'LL_HOR' => 'Hora',
        'LL_VD' => 'Vendedor',
        'LL_INC' => 'Observaciones',
        'LL_RES' => 'Resuelto',

        //Formulario de Visitas
        'VI_FEC' => 'Fecha',
        'VI_HORA' => 'Hora',
        'VI_TPAC' => 'Acción Comercial',
        'VI_EST' => 'Estado',
        'VI_USU' => 'Usuario',
        'VI_VD' => 'Vendedor',
        'VI_CCL' => 'Código Cliente',
        'VI_FRES' => 'Fecha Resolución',
        'VI_VISI' => '¿Visitado?',
        'VI_PCON' => 'Persona de Contacto',
        'VI_HORAR' => 'Hora Real',
        'VI_HORAS' => 'Horas',
        'VI_KMS' => 'Kms',
        'VI_DIETAS' => 'Dietas',


        //******** SAT & PRODUCCIÓN  *********//

        //Formulario de Apertura de Asistencias
        'PT_CCL' => 'Cliente',
        'PT_TNR' => 'Técnico que recibe',
        'PT_TNA' => 'Técnico Asignado',
        'PT_PER' => 'Ha llamado',
        'PT_ALM' => 'Almacén',
        'PT_EST' => 'Estado',
        'PT_FEC' => 'Fecha',
        'PT_HAV' => 'Hora',
        'PT_DSI' => 'Descripción Incidencia',
        'PT_MAQ' => 'Máquina con Incidencias',
        'PT_LNA' => 'Servicios y Artículos',
        'PT_LSFI' => 'Fichajes',

        //Formulario de Partes de Producción
        'PX_FEC' => 'Fecha',
        'PX_ALM' => 'Almacén Destino',
        'PX_ALMP' => 'Almacén Producción',
        'PX_OBS' => 'Observaciones',

        //Formulario Posibilidades de Producción
        'id' => 'Código',
        'AR_ALM' => 'Almacén',

        //Formulario Necesidades de Producción
        'id' => 'Código',
        'AR_ALM' => 'Almacén',
        'AR_UES' => 'Número de Unidades',

        //Formulario de máquinas
        'id' => 'Nº Serie',
        'MQ_CDA' => 'Artículo',
        'MQ_VDO' => '¿Vendido?',
        'MQ_ES' => 'Estado',
        'MQ_CDP' => 'Proveedor',
        'MQ_DES' => 'Descripción',
        'MQ_GAR' => 'Vencimiento Garantía',
        'MQ_REF' => 'Ref. Proveedor',
        'MQ_OBS' => 'Observaciones',
        'MQ_FCO' => 'Fecha Compra',
        'MQ_ALC' => 'Albarán de Compra',
        'MQ_PCOS' => 'Precio Coste',
        'MQ_CCL' => 'Cliente',
        'MQ_FV' => 'Fecha Venta',
        'MQ_ALV' => 'Albarán de Venta',
        'MQ_PVEN' => 'Precio Venta',
        //******** FIN SAT & PRODUCCIÓN  *********//


        //*********UTILIDADES*********//



        //*********FIN UTILIDADES*********//

        //Conexión contable
        'F_0' => 'Desde Fecha',
        'F_1' => 'Hasta Fecha',
        'F_4' => 'Fecha Asiento',

        //Importación tarifas
        'TX_LNAS' => 'Fichero',
        'R1' => 'Separador Decimal'

    ],

];
