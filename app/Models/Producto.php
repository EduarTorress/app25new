<?php

namespace App\Models;

use Core\Clases\conexion;
use Core\Routing\Modelo;
use PDO;
use PDOException;

class Producto extends Modelo
{
    public int $txtidart = 0;
    public string $txtCodigo = "";
    public int $cmbgrupo = 0;
    public int $cmbcategoria = 0;
    public int $cmbmarca = 0;
    public string $txtdescrip = "";
    public string $cmbunidad = "";
    public float $txtStockMin = 0;
    public float $txtStockMax = 0;
    public float $txtcostosig = 0;
    public float $txtcostocig = 0;
    public float $txtcoston = 0;
    public float $txtcostot = 0;
    public float $txtprecio = 0;
    public int $txtpeso = 0;

    function BuscarProductos($buscar, $nd, $opt, $nid)
    {
        $proyecto = (empty($_SESSION['config']['proyecto']) ? '' : $_SESSION['config']['proyecto']);
        $sql = "call promuestraproductos1(:abuscar,:nd,:opt,:nid)";
        $productosxsucu = empty($_SESSION['config']['productoxsucu']) ? 'N' : $_SESSION['config']['productoxsucu'];
        if ($productosxsucu == 'S') {
            if ($_SESSION['idalmacen'] == '3') {
                $sql = "call promuestraproductosm(:abuscar,:nd,:opt,:nid)";
            } else {
                $nd = $_SESSION['idalmacen'];
            }
        }
        if ($proyecto == 'xsysg') {
            $nd = $_SESSION['idalmacen'];
        }
        $lista = array();
        $data = ['resultado' => false];
        $lista['items'] = array();
        $query = $this->prepare($sql);
        try {
            $cbuscar = str_replace(" ", "%", $buscar);
            $query->execute([
                'abuscar' => trim($cbuscar),
                'nd' => $nd,
                'opt' => $opt,
                'nid' => $nid
            ]);
            if ($query->rowcount()) {
                while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
                    $cinco = (isset($row['cin'])) ? $row['cin'] : 0;
                    $seis = (isset($row['sei'])) ? $row['sei'] : 0;
                    $nprecio0 = (isset($row['pre0'])) ? $row['pre0'] : 0;
                    $descri1 = (isset($row['descri1'])) ? $row['descri1'] : '';
                    $ccoda1 = (isset($row['prod_cod1'])) ? $row['prod_cod1'] : '';
                    $cmarca = (isset($row['dmar'])) ? $row['dmar'] : '';
                    // $cpresentacion = (isset($row['prod_deta'])) ? $row['prod_deta'] : '';
                    // $ocant = (isset($row['prod_cant'])) ? $row['prod_cant'] : 0;
                    $item = array(
                        "idart" => $row['idart'],
                        "descri" => $row['descri'],
                        "uno" => $row['uno'],
                        "dos" => $row['dos'],
                        "tre" => $row['tre'],
                        "cua" => $row['cua'],
                        "pre1" => $row['pre1'],
                        "pre2" => $row['pre2'],
                        "pre3" => $row['pre3'],
                        "sei" => $seis,
                        "cin" => $cinco,
                        "pre0" => $nprecio0,
                        "prod_cod1" => $ccoda1,
                        "descri1" => $descri1,
                        "peso" => $row['peso'],
                        "prec" => $row['prec'],
                        "tipro" => $row['tipro'],
                        #datos para registro y modificación de productos
                        "marca" => $cmarca, #marca
                        "idmarca" => $row['idmar'],
                        "dcat" => empty($row['dcat']) ? ' ' : $row['dcat'],
                        "idgrupo" => $row['idgrupo'], #grupo
                        "idcat" => $row['idcat'], #linea
                        "unid" => $row['unid'], #unidad
                        "idflete" => $row['idflete'], #flete
                        "prod_smin" => $row['prod_smin'], # stock minimo
                        "prod_smax" => $row['prod_smax'], #stock máximo
                        "costocigv" => $row['costo'], #costo con igv
                        "costo" => $row['costo'],
                        "flete" => $row['flete'], #costo de flete
                        "tmon" => $row['tmon'], #tipo de moneda
                        "prod_come" => $row['prod_come'], #comisión efectivo
                        "prod_comc" => $row['prod_comc'], #comisión crédito
                        "prod_uti1" => $row['prod_uti1'], #% precio mayor
                        "prod_uti2" => $row['prod_uti2'], #% precio especial
                        "prod_uti3" => $row['prod_uti3'], #% precio menor
                        "txtcoda1" => $row['coda1'],
                        "pres_desc" => (isset($row['pres_desc'])) ? $row['pres_desc'] : 'UNID',
                        "epta_prec" => (isset($row['epta_prec'])) ? $row['epta_prec'] : $row['pre1'],
                        "epta_cant" => (isset($row['epta_cant'])) ? $row['epta_cant'] : '1',
                        "epta_idep" => (isset($row['epta_idep'])) ? $row['epta_idep'] : '0',
                        "epta_cost" => (isset($row['epta_cost'])) ? $row['epta_cost'] : '',
                        "prod_tigv" => (empty($row['prod_tigv'])) ? 1 : $row['prod_tigv'],
                        "epta_pcor" => (empty($row['epta_pcor'])) ? 0 : $row['epta_pcor']
                    );
                    array_push($lista["items"], $item);
                }
                $data = array();
                $data = ["estado" => true, 'lista' => $lista, 'mensaje' => 'Ok'];
            } else {
                $data = ["estado" => false, 'lista' => $lista, 'mensaje' => "No hay resultados para mostrar"];
            }
        } catch (PDOException $e) {
            $data = ["estado" => false, 'lista' => $lista, 'mensaje' => "Error al conectar" . $e->getMessage()];
        }
        return $data;
    }
    // function buscarProductoPorID($id)
    // {
    //     try {
    //         $sql = "SELECT idart,descri,unid,prec,peso,uno FROM fe_art WHERE idart=:idart";
    //         $query = $this->prepare($sql);
    //         $query->setFetchMode(PDO::FETCH_ASSOC);
    //         $query->execute(['idart' => $id]);
    //         return $query;
    //     } catch (PDOException $e) {
    //         $rpta = array("mensaje" => $e->getMessage(), "estado" => '0', "lista" => []);
    //         return $rpta;
    //     }
    // }
    function registrarProducto($datos)
    {
        $proyecto = (empty($_SESSION['config']['proyecto']) ? '' : $_SESSION['config']['proyecto']);
        $sql = "SELECT FuncreaProductos(:cdesc,:cunid,:nprec,:ncosto,
        :txtprecioma,:txtprecioe,:txtpreciome,:npeso,:ccat,:cmar,:ctipro,:nflete,:cm,'web',
        :ncome,:ncomc,:nutil1,:nutil2,:nutil3,:nidusua,:nsmax,:nsmin, 
        :ccodigo1,:ndolar,:coda1,:prod_tigv) AS id";
        try {
            $execsql = $this->prepare($sql);
            $execsql->execute([
                'cdesc' => $datos['txtdescrip'],
                'cunid' => $datos['cmbunidad'],
                'nprec' => $datos['txtcostosig'],
                'ncosto' => $datos['txtcoston'],
                'txtprecioma' => $datos['txtprecioma'],
                'txtprecioe' => $datos['txtprecioe'],
                'txtpreciome' => $datos['txtpreciome'],
                'npeso' => $datos['txtpeso'],
                'ccat' => $datos['cmbcategoria'],
                'cmar' => $datos['cmbmarca'],
                'ctipro' => $datos['cmbtipp'],
                'nflete' => ($proyecto != 'xsys5' ?  $datos['cmbtipotransporte'] : $datos['txtcostot']),
                'cm' => $datos['cmbMoneda'],
                'ncome' => (empty($datos['txtcomisione']) ? 0 : $datos['txtcomisione']),
                'ncomc' => (empty($datos['txtcomisionc']) ? 0 : $datos['txtcomisionc']),
                'nutil1' => (empty($datos['txtporcprecma']) ? 0 : $datos['txtporcprecma']),
                'nutil2' => (empty($datos['txtporcpreces']) ? 0 : $datos['txtporcpreces']),
                'nutil3' => (empty($datos['txtporcprecem']) ? 0 : $datos['txtporcprecem']),
                'nidusua' => $datos['nidusua'],
                'nsmax' => $datos['txtStockMax'],
                'nsmin' => $datos['txtStockMin'],
                'ccodigo1' => $datos['txtcodigo'],
                'ndolar' => $datos['dolar'],
                'coda1' => $datos['txtcoda1'],
                'prod_tigv' => $datos['prod_tigv']
            ]);
            $rpta = ['estado' => true, 'idregistro' => $execsql->fetchColumn()];
        } catch (PDOException $pdo_error) {
            $rpta = ['estado' => false, 'idregistro' => $pdo_error];
        }
        return $rpta;
    }
    // function registrarProductoparaselva($datos)
    // {
    //     $sql = "SELECT FuncreaProductos(:cdesc,:cunid,:nprec, :ncosto,
    //     :txtprecioma,:txtprecioe,:txtpreciome,:npeso,:ccat,:cmar,:ctipro,:nflete,:cm,'web',
    //     :ncome,:ncomc,:nutil1,:nutil2,:nutil3,:nidusua,:nsmax,:nsmin, 
    //     :ccodigo1,:ndolar,:coda1,:prod_tigv) AS id";
    //     try {
    //         $execsql = $this->prepare($sql);
    //         $execsql->execute([
    //             'cdesc' => $datos['txtdescrip'],
    //             'cunid' => $datos['cmbunidad'],
    //             'nprec' => $datos['txtcostosig'],
    //             'ncosto' => $datos['txtcoston'],
    //             'txtprecioma' => $datos['txtprecioma'],
    //             'txtprecioe' => $datos['txtprecioe'],
    //             'txtpreciome' => $datos['txtpreciome'],
    //             'npeso' => $datos['txtpeso'],
    //             'ccat' => $datos['cmbcategoria'],
    //             'cmar' => $datos['cmbmarca'],
    //             'ctipro' => $datos['cmbtipp'],
    //             'nflete' => $datos['txtcostot'],
    //             'cm' => $datos['cmbMoneda'],
    //             'ncome' => (empty($datos['txtcomisione']) ? 0 : $datos['txtcomisione']),
    //             'ncomc' => (empty($datos['txtcomisionc']) ? 0 : $datos['txtcomisionc']),
    //             'nutil1' => (empty($datos['txtporcprecma']) ? 0 : $datos['txtporcprecma']),
    //             'nutil2' => (empty($datos['txtporcpreces']) ? 0 : $datos['txtporcpreces']),
    //             'nutil3' => (empty($datos['txtporcprecem']) ? 0 : $datos['txtporcprecem']),
    //             'nidusua' => $datos['nidusua'],
    //             'nsmax' => $datos['txtStockMax'],
    //             'nsmin' => $datos['txtStockMin'],
    //             'ccodigo1' => $datos['txtcodigo'],
    //             'ndolar' => $datos['dolar'],
    //             'coda1' => $datos['txtcoda1'],
    //             'prod_tigv' => $datos['prod_tigv']
    //         ]);
    //         $rpta = ['estado' => true, 'idregistro' => $execsql->fetchColumn()];
    //     } catch (PDOException $pdo_error) {
    //         $rpta = ['estado' => false, 'idregistro' => $pdo_error];
    //     }
    //     return $rpta;
    // }
    function actualizarProducto($datos)
    {
        // $sql = "update fe_art set descri=:txtdescrip,unid=:cmbunidad,uno=:txtStockMin,peso=:txtpeso,prec=:txtprecio where idart=:txtidart";
        // try {
        //     $query = $this->prepare($sql);
        //     $query->execute([
        //         "txtdescrip" => $this->txtdescrip,
        //         "cmbunidad" => $this->cmbunidad,
        //         "txtStockMin" => $this->txtStockMin,
        //         "txtpeso" => $this->txtpeso,
        //         "txtprecio" => $this->txtprecio,
        //         "txtidart" => $this->txtidart
        //     ]);
        //     $rpta = array('mensaje' => $query->errorInfo(), "estado" => '1');
        //     return $rpta;
        // } catch (PDOException $pdo_error) {
        //     $rpta = array('mensaje' => $query->errorInfo(), "estado" => '0');
        //     return $rpta;
        // }
        $proyecto = (empty($_SESSION['config']['proyecto']) ? '' : $_SESSION['config']['proyecto']);
        $sql = "call ProActualizaProductos(:cdesc,:cunid,:ncosto,
        :txtprecioma,:txtprecioe,:txtpreciome,:npeso,:ccat,:cmar,:ctipro,:nflete,:cm,:nprec,
        :nidgrupo,:nutil1,:nutil2,:nutil3,:ncome,:ncomc,:nidusua,:idart,:nsmax,:nsmin, 
        :ccodigo1,:ndolar,'A',:coda1,:prod_tigv)";
        try {
            $query = $this->prepare($sql);
            $query->execute([
                'cdesc' => $datos['txtdescrip'],
                'cunid' => $datos['cmbunidad'],
                'ncosto' => $datos['txtcoston'],
                'txtprecioma' => $datos['txtprecioma'],
                'txtprecioe' => $datos['txtprecioe'],
                'txtpreciome' => $datos['txtpreciome'],
                'npeso' => $datos['txtpeso'],
                'ccat' => $datos['cmbcategoria'],
                'cmar' => $datos['cmbmarca'],
                'ctipro' => $datos['cmbtipp'],
                // 'nflete' => $datos['txtcostot'],
                'nflete' => ($proyecto != 'xsys5' ?  $datos['cmbtipotransporte'] : $datos['txtcostot']),
                'cm' => $datos['cmbMoneda'],
                'nprec' => $datos['txtcostosig'],
                "nidgrupo" => $datos['cmbgrupo'],
                'ncome' => $datos['txtcomisione'],
                'ncomc' => $datos['txtcomisionc'],
                'nutil1' => $datos['txtporcprecma'],
                'nutil2' => $datos['txtporcpreces'],
                'nutil3' => $datos['txtporcprecem'],
                'nidusua' => $datos['nidusua'],
                'idart' => $datos['idart'],
                'nsmax' => $datos['txtStockMax'],
                'nsmin' => $datos['txtStockMin'],
                'ccodigo1' => $datos['txtcodigo'],
                'ndolar' => $datos['dolar'],
                'coda1' => $datos['txtcoda1'],
                'prod_tigv' => $datos['prod_tigv']
            ]);
            foreach ($datos['presentaciones'] as $d) {
                // if ($proyecto == 'xsys5') {
                //     $sqlpresentaciones = "UPDATE fe_epta SET epta_cant=:epta_cant,epta_cost=:epta_cost,epta_marg=:epta_marg,
                //     epta_prec=:epta_prec,epta_mcor=" . $d['epta_mcor'] . ",epta_pcor=" . $d['epta_pcor'] . " WHERE epta_idep=:epta_idep";
                // } else {
                //     $sqlpresentaciones = "UPDATE fe_epta SET epta_cant=:epta_cant,epta_cost=:epta_cost,epta_marg=:epta_marg,epta_prec=:epta_prec WHERE epta_idep=:epta_idep";
                // }
                switch ($proyecto) {
                    case 'xsys5':
                        $sqlpresentaciones = "UPDATE fe_epta SET 
                        epta_cant=:epta_cant,
                        epta_cost=:epta_cost,
                        epta_marg=:epta_marg,
                        epta_prec=:epta_prec,
                        epta_mcor=" . $d['epta_mcor'] . ",
                        epta_pcor=" . $d['epta_pcor'] . " 
                        WHERE epta_idep=:epta_idep";
                        break;
                    case 'xsys3':
                        $sqlpresentaciones = "UPDATE fe_epta SET 
                        epta_cant=:epta_cant,
                        epta_cost=:epta_cost,
                        epta_marg=:epta_marg,
                        epta_prec=:epta_prec,
                        epta_coda='" . $d['epta_coda'] . "' 
                        WHERE epta_idep=:epta_idep";
                        break;
                    default:
                        $sqlpresentaciones = "UPDATE fe_epta SET 
                        epta_cant=:epta_cant,
                        epta_cost=:epta_cost,
                        epta_marg=:epta_marg,
                        epta_prec=:epta_prec 
                        WHERE epta_idep=:epta_idep";
                        break;
                }
                $execpresentaciones = $this->prepare($sqlpresentaciones);
                $execpresentaciones->execute([
                    'epta_cant' => $d['epta_cant'],
                    'epta_cost' => $d['epta_cost'],
                    'epta_marg' => $d['epta_marg'],
                    'epta_prec' => $d['epta_prec'],
                    'epta_idep' => $d['epta_idep']
                ]);
            }
            return true;
        } catch (PDOException $pdo_error) {
            echo $pdo_error;
            return false;
        }
    }
    // function actualizarProductoparaselva($datos)
    // {
    //     // $sql = "update fe_art set descri=:txtdescrip,unid=:cmbunidad,uno=:txtStockMin,peso=:txtpeso,prec=:txtprecio where idart=:txtidart";
    //     // try {
    //     //     $query = $this->prepare($sql);
    //     //     $query->execute([
    //     //         "txtdescrip" => $this->txtdescrip,
    //     //         "cmbunidad" => $this->cmbunidad,
    //     //         "txtStockMin" => $this->txtStockMin,
    //     //         "txtpeso" => $this->txtpeso,
    //     //         "txtprecio" => $this->txtprecio,
    //     //         "txtidart" => $this->txtidart
    //     //     ]);
    //     //     $rpta = array('mensaje' => $query->errorInfo(), "estado" => '1');
    //     //     return $rpta;
    //     // } catch (PDOException $pdo_error) {
    //     //     $rpta = array('mensaje' => $query->errorInfo(), "estado" => '0');
    //     //     return $rpta;
    //     // }
    //     $sql = "call ProActualizaProductos(:cdesc,:cunid,:ncosto,
    //     :txtprecioma,:txtprecioe,:txtpreciome,:npeso,:ccat,:cmar,:ctipro,:nflete,:cm,:nprec,
    //     :nidgrupo,:nutil1,:nutil2,:nutil3,:ncome,:ncomc,:nidusua,:idart,:nsmax,:nsmin, 
    //     :ccodigo1,:ndolar,'A',:coda1,:prod_tigv)";
    //     try {
    //         $query = $this->prepare($sql);
    //         $query->execute([
    //             'cdesc' => $datos['txtdescrip'],
    //             'cunid' => $datos['cmbunidad'],
    //             'ncosto' => $datos['txtcoston'],
    //             'txtprecioma' => $datos['txtprecioma'],
    //             'txtprecioe' => $datos['txtprecioe'],
    //             'txtpreciome' => $datos['txtpreciome'],
    //             'npeso' => $datos['txtpeso'],
    //             'ccat' => $datos['cmbcategoria'],
    //             'cmar' => $datos['cmbmarca'],
    //             'ctipro' => $datos['cmbtipp'],
    //             'nflete' => $datos['txtcostot'],
    //             'cm' => $datos['cmbMoneda'],
    //             'nprec' => $datos['txtcostosig'],
    //             "nidgrupo" => $datos['cmbgrupo'],
    //             'ncome' => $datos['txtcomisione'],
    //             'ncomc' => $datos['txtcomisionc'],
    //             'nutil1' => $datos['txtporcprecma'],
    //             'nutil2' => $datos['txtporcpreces'],
    //             'nutil3' => $datos['txtporcprecem'],
    //             'nidusua' => $datos['nidusua'],
    //             'idart' => $datos['idart'],
    //             'nsmax' => $datos['txtStockMax'],
    //             'nsmin' => $datos['txtStockMin'],
    //             'ccodigo1' => $datos['txtcodigo'],
    //             'ndolar' => $datos['dolar'],
    //             'coda1' => $datos['txtcoda1'],
    //             'prod_tigv' => $datos['prod_tigv']
    //         ]);
    //         return true;
    //     } catch (PDOException $pdo_error) {
    //         echo $pdo_error;
    //         return false;
    //     }
    // }
    function updateStock($cabecera, $detalle)
    {
        $data = array();
        try {
            $con = new conexion();
            $pdo = $con->conectar();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->beginTransaction();
            $sqlIC = "SELECT FunIngresaCabeceraCV(:ctdoc,:cform,:cndoc,:dfecha,:dfechar,:cdetalle,:nv,:nigv,:nt,:cndo2,:cm,
                :ndolar,:ni,:ctg,:ccodp,:cmvto,:nus,:opt,:nidcodt,:n1,:n2,:n3,:nitem,:npvta,0) AS id";
            $exeIC = $pdo->prepare($sqlIC);
            $exeIC->execute([
                'ctdoc' => $cabecera['ctdoc'],
                'cform' => $cabecera['cform'],
                'cndoc' => $cabecera['cndoc'],
                'dfecha' => $cabecera['dfecha'],
                'dfechar' => $cabecera['dfechar'],
                'cdetalle' => $cabecera['cdetalle'],
                'nv' => $cabecera['nv'],
                'nigv' => $cabecera['nigv'],
                'nt' => $cabecera['nt'],
                'cndo2' => $cabecera['cndo2'],
                'cm' => $cabecera['cm'],
                'ndolar' => $cabecera['ndolar'],
                'ni' => $cabecera['ni'],
                'ctg' => $cabecera['ctg'],
                'ccodp' => $cabecera['ccodp'],
                'cmvto' => $cabecera['cmvto'],
                'nus' => $cabecera['nus'],
                'opt' => $cabecera['opt'],
                'nidcodt' => $cabecera['nidcodt'],
                'n1' => 0,
                'n2' => 0,
                'n3' => 0,
                'nitem' => $cabecera['nitem'],
                'npvta' => $cabecera['npvta']
            ]);
            $id = $exeIC->fetchColumn();
            foreach ($detalle as $d) {
                // $cant = floatval($d['ingreso']) - floatval($d['stock']);
                $cant = floatval($d['ingreso']) - floatval($d['stock']);
                $sqlIK = "SELECT FunIngresaKardex1(:idauto,:cc,:ctipo,:npr,:nct,:cincl,:tmvto,:ccdov,:calma,:nidcosto1,:vcom,0,'UNIDAD',1,0,'','2000-01-01') AS NID";
                $exeIK = $pdo->prepare($sqlIK);
                $exeIK->execute([
                    'idauto' => $id,
                    'cc' => $d['idart'],
                    'ctipo' => 'C',
                    'npr' => '0',
                    'nct' => $cant,
                    'cincl' => 'I',
                    'tmvto' => 'K',
                    'ccdov' => '0',
                    'calma' => $cabecera['nidcodt'],
                    'nidcosto1' => '0',
                    'vcom' => '0'
                ]);
                $sqlAS = "CALL astock(:coda,:nalma,:ccant,:ctipo,1)";
                $exeAS = $pdo->prepare($sqlAS);
                $exeAS->execute([
                    'coda' => $d['idart'],
                    'nalma' => $cabecera['nidcodt'],
                    'ccant' =>  $cant,
                    'ctipo' => 'C'
                ]);
            }
            Serie::aumentarcorrelativo($cabecera['idserie'], $pdo);
            $pdo->commit();
            $data = ["mensaje" => 'Se ingreso correctamente el documento ' . $cabecera['cndoc'], 'estado' => '1'];
        } catch (PDOException $pdo_error) {
            $pdo->rollBack();
            $data = ["mensaje" => 'Hubieron problemas al ingresar stock ' . $pdo_error->getMessage(), 'estado' => '0'];
        } finally {
            $con->close();
        }
        return json_encode($data);
    }
    function consultarTrapaso($ndoc, $tdoc)
    {
        $sql = "SELECT a.ndoc,a.fech,a.mone,b.razo,a.impo AS importe,a.idprov AS codi,idauto,a.idusua AS idusuac FROM
        fe_rcom AS a JOIN fe_prov AS b USING(idprov) WHERE a.ndoc=:ndoc AND tdoc=:tdoc AND a.acti<>'I'";
        $query = $this->prepare($sql);
        $query->execute([
            'ndoc' => $ndoc,
            'tdoc' => $tdoc
        ]);
        $listado = $query->fetchAll(PDO::FETCH_ASSOC);
        $data = ['mensaje' => 'Se obtuvieron los resultados correctamente', 'listado' => $listado, 'estado' => '1'];
        return $data;
    }
    function calcularstockproducto($nidart, $nidalma)
    {
        $sql = "SELECT a.tcompras- a.tventas as stock
        FROM (SELECT b.idart,SUM(IF(b.tipo='C',b.cant,0)) AS tcompras,SUM(IF(b.tipo='V',b.cant,0)) AS tventas,b.alma
        FROM fe_kar AS b WHERE b.acti<>'I' and b.alma=:nalma and b.idart=:nidart GROUP BY  idart) AS a";
        $query = $this->prepare($sql);
        $query->execute([
            "nalma" => $nidalma,
            "nidart" => $nidart
        ]);
        $listado = $query->fetchColumn();
        return $listado;
    }
    function anularTraspaso($id)
    {
        try {
            $sql = "update fe_rcom set acti='I' where idauto=:id";
            $st = $this->prepare($sql);
            $st->execute([
                'id' => $id
            ]);
            $data = ['mensaje' => 'Se elimino correctamente', 'listado' => [], 'estado' => '1'];
        } catch (PDOException $e) {
            $data = ['mensaje' => 'Ocurrió un error' . $e->getMessage(), 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function consultarvtasxprod($ano)
    {
        $sql = "SELECT b.razo,c.fech,cant,prec,c.mone,c.tdoc,c.ndoc,MONTH(c.fech) as mes FROM fe_kar as a INNER JOIN fe_rcom  as c
        ON(c.idauto=a.idauto) 
        inner join fe_clie as b ON (b.idclie=c.idcliente) 
        WHERE idart=:idart AND a.tipo='V' and c.acti<>'I' and a.acti='A' and YEAR(c.fech)=:ano order by c.fech desc;";
        $query = $this->prepare($sql);
        $query->execute([
            'idart' => $this->txtidart,
            'ano' => $ano
        ]);
        $listado = $query->fetchAll(PDO::FETCH_ASSOC);
        $data = ['mensaje' => 'Se obtuvieron los resultados correctamente', 'listado' => $listado, 'estado' => '1'];
        return $data;
    }
    function consultarcompxprod($ano)
    {
        $proyecto = (empty($_SESSION['config']['proyecto']) ? '' : $_SESSION['config']['proyecto']);
        $sql = "SELECT b.razo,c.fech,cant," . ($proyecto != 'xsys5' ? "ROUND(prec*c.vigv,2)" : 'prec') . " as prec,c.mone,c.tdoc,c.ndoc,
		MONTH(c.fech) as mes FROM fe_kar as a
		INNER JOIN fe_rcom  as c ON(c.idauto=a.idauto)
		inner join fe_prov as b ON (b.idprov=c.idprov)
		WHERE idart=:idart and c.acti<>'I' and a.acti='A' and YEAR(c.fech)=:ano order by c.fech desc;";
        $query = $this->prepare($sql);
        $query->execute([
            'idart' => $this->txtidart,
            'ano' => $ano
        ]);
        $listado = $query->fetchAll(PDO::FETCH_ASSOC);
        $data = ['mensaje' => 'Se obtuvieron los resultados correctamente', 'listado' => $listado, 'estado' => '1'];
        return $data;
    }
    function consultarlogs()
    {
        $sql = "SELECT ap.*,u.nomb as usuario,descri as producto
                FROM fe_aproductos ap
                INNER JOIN fe_usua u ON ap.`prod_idus`=u.`idusua`
                INNER JOIN fe_art a ON ap.`prod_idar`=a.`idart`
                ORDER BY prod_fope DESC";
        $query = $this->prepare($sql);
        $query->execute();
        $listado = $query->fetchAll(PDO::FETCH_ASSOC);
        $data = ['mensaje' => 'Se obtuvieron los resultados correctamente', 'listado' => $listado, 'estado' => '1'];
        return $data;
    }
    function consultareliminados()
    {
        $sql = "SELECT a.idart,a.`descri` AS producto,u.`nomb` AS usuario,prod_fact AS fechaeliminacion
                FROM fe_art a
                INNER JOIN fe_usua u ON a.`prod_uact`=u.`idusua`
                WHERE prod_acti='I' AND prod_fact IS NOT NULL ORDER BY prod_fact desc";
        $query = $this->prepare($sql);
        $query->execute();
        $listado = $query->fetchAll(PDO::FETCH_ASSOC);
        $data = ['mensaje' => 'Se obtuvieron los resultados correctamente', 'listado' => $listado, 'estado' => '1'];
        return $data;
    }
    function verdetallecombo()
    {
        $sql = "SELECT descri,prec,idart FROM fe_epta c
        INNER JOIN fe_art a ON c.`epta_idar`=a.`idart`
        WHERE epta_coda=:idart AND epta_acti='A'";
        $query = $this->prepare($sql);
        $query->execute([
            'idart' => $this->txtidart
        ]);
        $listado = $query->fetchAll(PDO::FETCH_ASSOC);
        $data = ['mensaje' => 'Se obtuvieron los resultados correctamente', 'listado' => $listado, 'estado' => '1'];
        return $data;
    }
    function verificarsiyaexiste()
    {
        $sql = "SELECT * from fe_art where descri=:descri and prod_acti='A' limit 1";
        $query = $this->prepare($sql);
        $query->execute([
            'descri' => $this->txtdescrip
        ]);
        $listado = $query->fetchAll(PDO::FETCH_ASSOC);
        $data = ['mensaje' => 'Se obtuvieron los resultados correctamente', 'listado' => $listado, 'estado' => '1'];
        return $data;
    }
    function BuscarProductosadmin($buscar, $nd, $opt, $nid)
    {
        // $productosxsucu = empty($_SESSION['config']['productoxsucu']) ? 'N' : $_SESSION['config']['productoxsucu'];
        // if ($productosxsucu == 'S') {
        //     $nd = $_SESSION['idalmacen'];
        // }
        $lista = array();
        $data = ['resultado' => false];
        $lista['items'] = array();
        $sql = "call promuestraproductos1admin(:abuscar,:nd,:opt,:nid)";
        $query = $this->prepare($sql);
        try {
            $cbuscar = str_replace(" ", "%", $buscar);
            $query->execute([
                'abuscar' => trim($cbuscar),
                'nd' => $nd,
                'opt' => $opt,
                'nid' => $nid
            ]);
            if ($query->rowcount()) {
                while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
                    $cinco = (isset($row['cin'])) ? $row['cin'] : 0;
                    $seis = (isset($row['sei'])) ? $row['sei'] : 0;
                    $nprecio0 = (isset($row['pre0'])) ? $row['pre0'] : 0;
                    $descri1 = (isset($row['descri1'])) ? $row['descri1'] : '';
                    $ccoda1 = (isset($row['prod_cod1'])) ? $row['prod_cod1'] : '';
                    $cmarca = (isset($row['dmar'])) ? $row['dmar'] : '';
                    // $cpresentacion = (isset($row['prod_deta'])) ? $row['prod_deta'] : '';
                    // $ocant = (isset($row['prod_cant'])) ? $row['prod_cant'] : 0;
                    $item = array(
                        "idart" => $row['idart'],
                        "descri" => $row['descri'],
                        "uno" => $row['uno'],
                        "dos" => $row['dos'],
                        "tre" => $row['tre'],
                        "cua" => $row['cua'],
                        "pre1" => $row['pre1'],
                        "pre2" => $row['pre2'],
                        "pre3" => $row['pre3'],
                        "sei" => $seis,
                        "cin" => $cinco,
                        "pre0" => $nprecio0,
                        "prod_cod1" => $ccoda1,
                        "descri1" => $descri1,
                        "peso" => $row['peso'],
                        "prec" => $row['prec'],
                        "tipro" => $row['tipro'],
                        #datos para registro y modificación de productos
                        "marca" => $cmarca, #marca
                        "idmarca" => $row['idmar'],
                        "idgrupo" => $row['idgrupo'], #grupo
                        "idcat" => $row['idcat'], #linea
                        "dcat" => empty($row['dcat']) ? ' ' : $row['dcat'], #linea
                        "unid" => $row['unid'], #unidad
                        "idflete" => $row['idflete'], #flete
                        "prod_smin" => $row['prod_smin'], # stock minimo
                        "prod_smax" => $row['prod_smax'], #stock máximo
                        "costocigv" => $row['costo'], #costo con igv
                        "costo" => $row['costo'],
                        "flete" => $row['flete'], #costo de flete
                        "tmon" => $row['tmon'], #tipo de moneda
                        "prod_come" => $row['prod_come'], #comisión efectivo
                        "prod_comc" => $row['prod_comc'], #comisión crédito
                        "prod_uti1" => $row['prod_uti1'], #% precio mayor
                        "prod_uti2" => $row['prod_uti2'], #% precio especial
                        "prod_uti3" => $row['prod_uti3'], #% precio menor
                        "txtcoda1" => $row['coda1'],
                        "pres_desc" => (isset($row['pres_desc'])) ? $row['pres_desc'] : 'UNID',
                        "epta_prec" => (isset($row['epta_prec'])) ? $row['epta_prec'] : $row['pre1'],
                        "epta_cant" => (isset($row['epta_cant'])) ? $row['epta_cant'] : '1',
                        "epta_idep" => (isset($row['epta_idep'])) ? $row['epta_idep'] : '0',
                        "prod_tigv" => (empty($row['prod_tigv'])) ? 1 : $row['prod_tigv'],
                        "prod_dola" => (empty($row['prod_dola']) ? session()->get('gene_dola') : $row['prod_dola'])
                        #falta sacar la formula del costo neto
                    );
                    array_push($lista["items"], $item);
                }
                $data = array();
                $data = ["estado" => true, 'lista' => $lista, 'mensaje' => 'Ok'];
            } else {
                $data = ["estado" => false, 'lista' => $lista, 'mensaje' => "No hay resultados para mostrar"];
            }
        } catch (PDOException $e) {
            $data = ["estado" => false, 'lista' => $lista, 'mensaje' => "Error al conectar" . $e->getMessage()];
        }
        return $data;
    }
    function anularProducto($idart)
    {
        try {
            $sql = "update fe_art set prod_acti='I',prod_uact=:idusua,prod_fact=LOCALTIME() where idart=:idart";
            $st = $this->prepare($sql);
            $st->execute([
                'idart' => $idart,
                'idusua' => $_SESSION['usuario_id']
            ]);
            $data = ['mensaje' => 'Se elimino correctamente', 'listado' => [], 'estado' => '1'];
        } catch (PDOException $e) {
            $data = ['mensaje' => 'Ocurrió un error' . $e->getMessage(), 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function verificarmovimientos($idart)
    {
        $sql = "SELECT * FROM fe_kar k 
                INNER JOIN fe_rcom r ON k.`idauto`=r.`idauto`
                WHERE idart=:idart AND k.acti='A' AND r.tdoc IN('01','03')  AND k.alma<>0";
        $st = $this->prepare($sql);
        $st->execute([
            'idart' => $idart
        ]);
        $lista = $st->fetchAll(PDO::FETCH_ASSOC);
        if (count($lista) > 0) {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '1'];
        } else {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function listarlotesyfechasvto($idart)
    {
        $sql = "SELECT `t`.`fech_fvto` AS `kar_fvto`,`t`.`fech_lote` AS `kar_lote`,`t`.`fech_idka` AS `fech_idka`,`a`.`alma`AS `alma`,a.cant
                FROM (SELECT idkar,alma,SUM(IF((`tipo` = 'C'),(`cant` * `kar_equi`),-((`cant` * `kar_equi`)))) AS `cant` FROM
                `fe_kar` WHERE acti='A' AND idart=:idart GROUP BY idkar,alma HAVING `cant` > 0 ) AS  `a`
                JOIN `fe_fechas` `t` ON `t`.`fech_idka` = `a`.`idkar`";
        $st = $this->prepare($sql);
        $st->execute([
            'idart' => $idart
        ]);
        $lista = $st->fetchAll(PDO::FETCH_ASSOC);
        if (count($lista) > 0) {
            $data = ['mensaje' => '', 'listado' => $lista, 'estado' => '1'];
        } else {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function verificarsiexistecodprov($codprov)
    {
        $sql = "SELECT * FROM fe_art WHERE trim(coda1)=trim(:codprov) AND prod_acti='A'";
        $st = $this->prepare($sql);
        $st->execute([
            'codprov' => $codprov
        ]);
        $lista = $st->fetchAll(PDO::FETCH_ASSOC);
        if (count($lista) > 0) {
            $data = ['mensaje' => '', 'listado' => $lista, 'estado' => '1'];
        } else {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function verificarsiexistecodigobarras($codbarras)
    {
        $sql = "SELECT * FROM fe_art WHERE trim(prod_coda1)=trim(:codbarras) AND prod_acti='A'";
        $st = $this->prepare($sql);
        $st->execute([
            'codbarras' => $codbarras
        ]);
        $lista = $st->fetchAll(PDO::FETCH_ASSOC);
        if (count($lista) > 0) {
            $data = ['mensaje' => '', 'listado' => $lista, 'estado' => '1'];
        } else {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function verificasiexistecodbarrasactu($codbarras, $idart)
    {
        $sql = "SELECT * FROM fe_art WHERE trim(prod_cod1)=trim(:codbarras) AND prod_acti='A' and idart<>:idart";
        $st = $this->prepare($sql);
        $st->execute([
            'codbarras' => $codbarras,
            'idart' => $idart
        ]);
        $lista = $st->fetchAll(PDO::FETCH_ASSOC);
        if (count($lista) > 0) {
            $data = ['mensaje' => '', 'listado' => $lista, 'estado' => '1'];
        } else {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function verificarsiexistecodprovactu($codprov, $idart)
    {
        $sql = "SELECT * FROM fe_art WHERE trim(coda1)=trim(:codprov) AND prod_acti='A' and idart<>:idart";
        $st = $this->prepare($sql);
        $st->execute([
            'codprov' => $codprov,
            'idart' => $idart
        ]);
        $lista = $st->fetchAll(PDO::FETCH_ASSOC);
        if (count($lista) > 0) {
            $data = ['mensaje' => '', 'listado' => $lista, 'estado' => '1'];
        } else {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function consultarstockxminimos()
    {
        $sql = "SELECT * FROM fe_art a WHERE prod_acti='A' AND prod_smin>0";
        $st = $this->prepare($sql);
        $st->execute();
        $lista = $st->fetchAll(PDO::FETCH_ASSOC);
        if (count($lista) >= 1) {
            $data = ['mensaje' => '', 'listado' => $lista, 'estado' => '1'];
        } else {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
    function consultarstockxalerta()
    {
        $sql = "SELECT (uno+dos+tre+cua+cin) AS stock,prod_smin FROM fe_art a WHERE prod_acti='A' AND prod_smin>(uno+dos+tre+cua+cin) LIMIT 1;";
        $st = $this->prepare($sql);
        $st->execute();
        $lista = $st->fetchAll(PDO::FETCH_ASSOC);
        if (count($lista) >= 1) {
            $data = ['mensaje' => '', 'listado' => $lista, 'estado' => '1'];
        } else {
            $data = ['mensaje' => '', 'listado' => [], 'estado' => '0'];
        }
        return $data;
    }
}
