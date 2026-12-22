<?php

namespace NFePHP\NFe;

/**
 * Classe a construção do xml da NFe modelo 55 e modelo 65
 * Esta classe basica está estruturada para montar XML da NFe para o
 * layout versão 3.10, os demais modelos serão derivados deste
 *
 * @category  API
 * @package   NFePHP\NFe\
 * @copyright Copyright (c) 2008-2017
 * @license   http://www.gnu.org/licenses/lgpl.txt LGPLv3+
 * @license   https://opensource.org/licenses/MIT MIT
 * @license   http://www.gnu.org/licenses/gpl.txt GPLv3+
 * @author    Roberto L. Machado <linux.rlm at gmail dot com>
 * @link      http://github.com/nfephp-org/sped-nfe for the canonical source repository
 */

use NFePHP\Common\Keys;
use NFePHP\Common\DOMImproved as Dom;
use NFePHP\Common\Strings;
use NFePHP\NFe\Common\Gtin;
use stdClass;
use RuntimeException;
use DOMElement;
use DateTime;

class Make
{
    /**
     * @var array
     */
    public $erros = [];
    /**
     * @var string
     */
    public $chNFe;
    /**
     * @var string
     */
    public $xml;
    /**
     * @var string
     */
    protected $version;
    /**
     * @var integer
     */
    protected $mod = 55;
    /**
     * @var \NFePHP\Common\DOMImproved
     */
    public $dom;
    /**
     * @var integer
     */
    protected $tpAmb = 2;
    /**
     * @var DOMElement
     */
    protected $NFe;
    /**
     * @var DOMElement
     */
    protected $infNFe;
    /**
     * @var DOMElement
     */
    protected $ide;

    /**
     * @var DOMElement
     */
    protected $gCompraGov;

    /**
     * @var DOMElement
     */
    protected $emit;

    /**
     * @var DOMElement
     */
    protected $avulsa;
    /**
     * @var DOMElement
     */
    protected $enderEmit;
    /**
     * @var DOMElement
     */
    protected $dest;
    /**
     * @var DOMElement
     */
    protected $enderDest;
    /**
     * @var DOMElement
     */
    protected $retirada;
    /**
     * @var DOMElement
     */
    protected $entrega;
    /**
     * @var DOMElement
     */
    protected $total;
    /**
     * @var DOMElement
     */
    protected $cobr;
    /**
     * @var DOMElement
     */
    protected $transp;
    /**
     * @var DOMElement
     */
    protected $infAdic;
    /**
     * @var DOMElement
     */
    protected $exporta;
    /**
     * @var DOMElement
     */
    protected $compra;
    /**
     * @var DOMElement
     */
    protected $cana;
    /**
     * @var DOMElement
     */
    protected $infNFeSupl;
    /**
     * @var DOMElement
     */
    protected $infIntermed;
    /**
     * @var array of DOMElements
     */
    protected $aNFref = [];

    /**
     * @var DOMElement
     */
    protected $gPagAntecipado;

    /**
     * @var array of DOMElements
     */
    protected $aDup = [];
    /**
     * @var array of DOMElements
     */
    protected $aPag = [];
    /**
     * @var array of DOMElements
     */
    protected $aDetPag = [];
    /**
     * @var array of DOMElements
     */
    protected $aReboque = [];
    /**
     * @var array of DOMElements
     */
    protected $aVol = [];
    /**
     * @var array of DOMElements
     */
    protected $aAutXML = [];
    /**
     * @var array of DOMElements
     */
    protected $aDet = [];
    /**
     * @var array of DOMElements
     */
    protected $aProd = [];
    /**
     * @var array of DOMElements
     */
    protected $aRastro = [];

    /**
     * @var array of DOMElements
     */

    protected $aInfProdNFF = [];

    /**
     * @var array of DOMElements
     */

    protected $aInfProdEmb = [];

    /**
     * @var array of DOMElements
     */
    protected $aNVE = [];
    /**
     * @var array of DOMElements
     */
    protected $aCest = [];

    /**
     * @var array of DOMElements
     */
    protected $aRECOPI = [];
    /**
     * @var array of DOMElements
     */
    protected $aIdentProd = [];
    /**
     * @var array of DOMElements
     */
    protected $aDetExport = [];
    /**
     * @var array of DOMElements
     */
    protected $aDI = [];
    /**
     * @var array of DOMElements
     */
    protected $aAdi = [];
    /**
     * @var array of DOMElements
     */
    protected $aVeicProd = [];
    /**
     * @var array of DOMElements
     */
    protected $aMed = [];
    /**
     * @var array of DOMElements
     */
    protected $aArma = [];
    /**
     * @var array of DOMElements
     */
    protected $aComb = [];
    /**
     * @var array of DOMElements
     */
    protected $aEncerrante = [];
    /**
     * @var array of DOMElements
     */
    protected $aOrigComb = [];
    /**
     * @var array of DOMElements
     */
    protected $aImposto = [];
    /**
     * @var array of DOMElements
     */
    protected $aICMS = [];
    /**
     * @var array of DOMElements
     */
    protected $aICMSUFDest = [];
    /**
     * @var array of DOMElements
     */
    protected $aIPI = [];
    /**
     * @var array of DOMElements
     */
    protected $aII = [];
    /**
     * @var array of DOMElements
     */
    protected $aISSQN = [];
    /**
     * @var array
     */
    protected $aPIS = [];
    /**
     * @var array of DOMElements
     */
    protected $aPISST = [];
    /**
     * @var array of DOMElements
     */
    protected $aCOFINS = [];
    /**
     * @var array of DOMElements
     */
    protected $aCOFINSST = [];

    /**
     * @var array of DOMElements
     */

    protected $aIS = [];

    /**
     * @var array of DOMElements
     */
    protected $aIBSCBS = [];

    /**
     * @var array of DOMElements
     */
    protected $aDFeReferenciado = [];
    /**
     * @var array of DOMElements
     */
    protected $aPagAntecipado = [];


    /**
     * @var array of DOMElements
     */
    protected $aImpostoDevol = [];
    /**
     * @var array of DOMElements
     */
    protected $aInfAdProd = [];
    /**
     * @var array of DOMElements
     */
    protected $aVItem = [];
    /**
     * @var array of DOMElements
     */
    protected $aObsCont = [];
    /**
     * @var array of DOMElements
     */
    protected $aObsFisco = [];
    /**
     * @var array of DOMElements
     */
    protected $aProcRef = [];
    /**
     * @var stdClass
     */
    protected $stdTot;

    protected $detPag;

    /**
     * @var DOMElement
     */
    protected $infRespTec;

    /**
     * @var string
     */
    protected $csrt;

    /**
     * Função construtora cria um objeto DOMDocument
     * que será carregado com o documento fiscal
     */
    public function __construct()
    {
        $this->dom = new Dom('1.0', 'UTF-8');
        $this->dom->preserveWhiteSpace = false;
        $this->dom->formatOutput = false;
        //elemento totalizador
        $this->stdTot = new \stdClass();
        $this->stdTot->vBC = 0;
        $this->stdTot->vICMS = 0;
        $this->stdTot->vICMSDeson = 0;
        $this->stdTot->vFCP = 0;
        $this->stdTot->vFCPUFDest = 0;
        $this->stdTot->vICMSUFDest = 0;
        $this->stdTot->vICMSUFRemet = 0;
        $this->stdTot->vBCST = 0;
        $this->stdTot->vST = 0;
        $this->stdTot->vFCPST = 0;
        $this->stdTot->vFCPSTRet = 0;
        $this->stdTot->vProd = 0;
        $this->stdTot->vProdLiqTot = 0;
        $this->stdTot->vFrete = 0;
        $this->stdTot->vSeg = 0;
        $this->stdTot->vDesc = 0;
        $this->stdTot->vII = 0;
        $this->stdTot->vIPI = 0;
        $this->stdTot->vIPIDevol = 0;
        $this->stdTot->vPIS = 0;
        $this->stdTot->vCOFINS = 0;
        $this->stdTot->vOutro = 0;
        $this->stdTot->vNF = 0;
        $this->stdTot->vTotTrib = 0;

        $this->stdTot->qBCMono = 0;
        $this->stdTot->vICMSMono = 0;
        $this->stdTot->qBCMonoReten = 0;
        $this->stdTot->vICMSMonoReten = 0;
        $this->stdTot->qBCMonoRet = 0;
        $this->stdTot->vICMSMonoRet = 0;
    }

    /**
     * Returns xml string and assembly it is necessary
     * @return string
     */
    public function getXML()
    {
        if (empty($this->xml)) {
            $this->montaNFe();
        }

        return $this->xml;
    }

    /**
     * Retorns the key number of NFe (44 digits)
     * @return string
     */
    public function getChave()
    {
        return $this->chNFe;
    }

    /**
     * Returns the model of NFe 55 or 65
     * @return int
     */
    public function getModelo()
    {
        return $this->mod;
    }

    /**
     * Call method of xml assembly. For compatibility only.
     * @return boolean
     */
    public function montaNFe()
    {
        return $this->monta();
    }

    /**
     * NFe xml mount method
     * this function returns TRUE on success or FALSE on error
     * The xml of the NFe must be retrieved by the getXML() function or
     * directly by the public property $xml
     * @return boolean
     */
    public function monta()
    {
        if (count($this->erros) > 0) {
            return false;
        }
        //cria a tag raiz da Nfe
        $this->buildNFe();
        //processa nfeRef e coloca as tags na tag ide
        foreach ($this->aNFref as $nfeRef) {
            $this->dom->appChild($this->ide, $nfeRef, 'Falta tag "ide"');
        }

        if ($this->gCompraGov) {
            $this->dom->appChild($this->ide, $this->gCompraGov, 'Falta tag "ide"');
        }

        if ($this->gPagAntecipado) {
            $this->dom->appChild($this->ide, $this->gPagAntecipado, 'Falta tag "ide"');
        }

        //monta as tags det com os detalhes dos produtos
        $this->buildDet();
        //[2] tag ide (5 B01)
        $this->dom->appChild($this->infNFe, $this->ide, 'Falta tag "infNFe"');
        //[8] tag emit (30 C01)
        $this->dom->appChild($this->infNFe, $this->emit, 'Falta tag "infNFe"');

        if ($this->avulsa) {
            $this->dom->appChild($this->infNFe, $this->avulsa, 'Falta tag "emit"');
        }

        //[10] tag dest (62 E01)
        $this->dom->appChild($this->infNFe, $this->dest, 'Falta tag "infNFe"');
        //[12] tag retirada (80 F01)
        $this->dom->appChild($this->infNFe, $this->retirada, 'Falta tag "infNFe"');
        //[13] tag entrega (89 G01)
        $this->dom->appChild($this->infNFe, $this->entrega, 'Falta tag "infNFe"');
        //[14] tag autXML (97a.1 G50)
        foreach ($this->aAutXML as $aut) {
            $this->dom->appChild($this->infNFe, $aut, 'Falta tag "infNFe"');
        }
        //[14a] tag det (98 H01)
        foreach ($this->aDet as $det) {
            $this->dom->appChild($this->infNFe, $det, 'Falta tag "infNFe"');
        }
        //[28a] tag total (326 W01)
        $this->dom->appChild($this->infNFe, $this->total, 'Falta tag "infNFe"');
        //mota a tag vol
        $this->buildVol();
        //[32] tag transp (356 X01)
        $this->dom->appChild($this->infNFe, $this->transp, 'Falta tag "infNFe"');
        //[39a] tag cobr (389 Y01)
        $this->dom->appChild($this->infNFe, $this->cobr, 'Falta tag "infNFe"');
        //[42] tag pag (398a YA01)
        //processa aPag e coloca as tags na tag pag
        $this->buildTagPag();

        //tag infIntermed( YB01 )
        if ($this->infIntermed) {
            $this->dom->appChild($this->infNFe, $this->infIntermed, 'Falta tag "infNFe"');
        }
        //[44] tag infAdic (399 Z01)
        $this->dom->appChild($this->infNFe, $this->infAdic, 'Falta tag "infNFe"');
        //[48] tag exporta (402 ZA01)
        $this->dom->appChild($this->infNFe, $this->exporta, 'Falta tag "infNFe"');
        //[49] tag compra (405 ZB01)
        $this->dom->appChild($this->infNFe, $this->compra, 'Falta tag "infNFe"');
        //[50] tag cana (409 ZC01)
        $this->dom->appChild($this->infNFe, $this->cana, 'Falta tag "infNFe"');

        //Responsável Técnico
        $this->dom->appChild($this->infNFe, $this->infRespTec, 'Falta tag "infNFe"');

        //[1] tag infNFe (1 A01)
        $this->dom->appChild($this->NFe, $this->infNFe, 'Falta tag "NFe"');
        //[0] tag NFe
        $this->dom->appendChild($this->NFe);
        // testa da chave
        $this->checkNFeKey($this->dom);
        $this->xml = $this->dom->saveXML();
        return true;
    }

    /**
     * Informações da NF-e A01 pai NFe
     * tag NFe/infNFe
     * @param  stdClass $std
     * @return DOMElement
     */
    public function taginfNFe(stdClass $std)
    {
        $possible = ['Id', 'versao', 'pk_nItem'];
        $std = $this->equilizeParameters($std, $possible);

        $chave = preg_replace('/[^0-9]/', '', $std->Id);
        $this->infNFe = $this->dom->createElement("infNFe");
        $this->infNFe->setAttribute(
            "versao",
            $std->versao
        );
        $this->infNFe->setAttribute("Id", 'NFe' . $chave);

        $this->version = $std->versao;
        if (!empty($std->pk_nItem)) {
            $this->infNFe->setAttribute("pk_nItem", $std->pk_nItem);
        }
        $this->chNFe = $chave;
        return $this->infNFe;
    }

    /**
     * Informações de identificação da NF-e B01 pai A01
     * NOTA: Ajustado para NT2016_002_v1.30
     * tag NFe/infNFe/ide
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagide(stdClass $std)
    {
        $possible = [
            'cUF',
            'cNF',
            'natOp',
            'indPag',
            'mod',
            'serie',
            'nNF',
            'dhEmi',
            'dhSaiEnt',
            'tpNF',
            'idDest',
            'cMunFG',
            'tpImp',
            'tpEmis',
            'cDV',
            'tpAmb',
            'finNFe',
            'indFinal',
            'indPres',
            'procEmi',
            'verProc',
            'dhCont',
            'xJust',
            'indIntermed',
            'cMunFGIBS',
            'tpNFDebito',
            'tpNFCredito',
            'dPrevEntrega',
            'cIndOp'
        ];
        $std = $this->equilizeParameters($std, $possible);
        if (empty($std->cNF)) {
            $std->cNF = Keys::random();
        }
        if (empty($std->cDV)) {
            $std->cDV = 0;
        }
        $this->tpAmb = $std->tpAmb;
        $this->mod = $std->mod;
        $identificador = 'B01 <ide> - ';

        // $dateNow = new \DateTime();

        // $dateTxt = new \DateTime($std->dhEmi);

        // $dateTxtSaida = new \DateTime($std->dhSaiEnt);
        //mudança privalia
        // if ($dateNow < $dateTxt){

        //      $std->dhEmi = date('c');

        //      $std->dhSaiEnt =  date('c');

        // }

        // if ($dateTxt > $dateTxtSaida){

        //     $std->dhSaiEnt =  $dateTxt->format('c');

        // }

        $ide = $this->dom->createElement("ide");

        $this->dom->addChild(
            $ide,
            "cUF",
            $std->cUF,
            true,
            $identificador . "Código da UF do emitente do Documento Fiscal"
        );
        $this->dom->addChild(
            $ide,
            "cNF",
            str_pad($std->cNF, 8, '0', STR_PAD_LEFT),
            true,
            $identificador . "Código Numérico que compõe a Chave de Acesso"
        );
        $this->dom->addChild(
            $ide,
            "natOp",
            Strings::replaceSpecialsChars(substr(trim($std->natOp), 0, 60)),
            true,
            $identificador . "Descrição da Natureza da Operação"
        );

        $this->dom->addChild(
            $ide,
            "mod",
            $std->mod,
            true,
            $identificador . "Código do Modelo do Documento Fiscal"
        );
        $this->dom->addChild(
            $ide,
            "serie",
            intval($std->serie),
            true,
            $identificador . "Série do Documento Fiscal"
        );
        $this->dom->addChild(
            $ide,
            "nNF",
            (int)$std->nNF,
            true,
            $identificador . "Número do Documento Fiscal"
        );
        $this->dom->addChild(
            $ide,
            "dhEmi",
            $std->dhEmi,
            true,
            $identificador . "Data e hora de emissão do Documento Fiscal"
        );
        if (!empty($std->dhSaiEnt)) {
            $this->dom->addChild(
                $ide,
                "dhSaiEnt",
                $std->dhSaiEnt,
                false,
                $identificador . "Data e hora de Saída ou da Entrada da Mercadoria/Produto"
            );
        }

        if (!empty($std->dPrevEntrega)) {
            $this->dom->addChild(
                $ide,
                "dPrevEntrega",
                $std->dPrevEntrega,
                false,
                $identificador . "Data da previsão de entrega ou disponibilização do bem (AAAA-MM-DD)"
            );
        }

        $this->dom->addChild(
            $ide,
            "tpNF",
            $std->tpNF,
            true,
            $identificador . "Tipo de Operação"
        );
        $this->dom->addChild(
            $ide,
            "idDest",
            $std->idDest,
            true,
            $identificador . "Identificador de local de destino da operação"
        );
        $this->dom->addChild(
            $ide,
            "cMunFG",
            $std->cMunFG,
            true,
            $identificador . "Código do Município de Ocorrência do Fato Gerador"
        );

        $this->dom->addChild(
            $ide,
            "cMunFGIBS",
            $std->cMunFGIBS,
            false,
            $identificador . "Código do Município de Ocorrência do Fato Gerador (IBS)"
        );

        $this->dom->addChild(
            $ide,
            "tpImp",
            $std->tpImp,
            true,
            $identificador . "Formato de Impressão do DANFE"
        );
        $this->dom->addChild(
            $ide,
            "tpEmis",
            $std->tpEmis,
            true,
            $identificador . "Tipo de Emissão da NF-e"
        );
        $this->dom->addChild(
            $ide,
            "cDV",
            !empty($std->cDV) ? $std->cDV : '0',
            true,
            $identificador . "Dígito Verificador da Chave de Acesso da NF-e"
        );
        $this->dom->addChild(
            $ide,
            "tpAmb",
            $std->tpAmb,
            true,
            $identificador . "Identificação do Ambiente"
        );
        $this->dom->addChild(
            $ide,
            "finNFe",
            $std->finNFe,
            true,
            $identificador . "Finalidade de emissão da NF-e"
        );

        $this->dom->addChild(
            $ide,
            'tpNFDebito',
            $std->tpNFDebito,
            false,
            $identificador . "Tipo de NF-e Débito"
        );

        $this->dom->addChild(
            $ide,
            'tpNFCredito',
            $std->tpNFCredito,
            false,
            $identificador . "Tipo de NF-e Crédito"
        );

        $this->dom->addChild(
            $ide,
            "indFinal",
            $std->indFinal,
            true,
            $identificador . "Indica operação com Consumidor final"
        );
        $this->dom->addChild(
            $ide,
            "indPres",
            $std->indPres,
            true,
            $identificador . "Indicador de presença do comprador no estabelecimento comercial no momento da operação"
        );

        if ($std->indIntermed != '') {

            $this->dom->addChild(
                $ide,
                "indIntermed",
                $std->indIntermed,
                true,
                $identificador . "Indicador de intermediador/marketplace"
            );
        }

        if (!empty($std->cIndOp)) {
            $this->dom->addChild(
                $ide,
                "cIndOp",
                $std->cIndOp,
                false,
                $identificador . "Código indicador do local da operação de fornecimento"
            );
        }

        $this->dom->addChild(
            $ide,
            "procEmi",
            $std->procEmi,
            true,
            $identificador . "Processo de emissão da NF-e"
        );
        $this->dom->addChild(
            $ide,
            "verProc",
            $std->verProc,
            true,
            $identificador . "Versão do Processo de emissão da NF-e"
        );
        if (!empty($std->dhCont) && !empty($std->xJust)) {
            $this->dom->addChild(
                $ide,
                "dhCont",
                $std->dhCont,
                true,
                $identificador . "Data e Hora da entrada em contingência"
            );
            $this->dom->addChild(
                $ide,
                "xJust",
                Strings::replaceSpecialsChars(substr(trim($std->xJust), 0, 256)),
                true,
                $identificador . "Justificativa da entrada em contingência"
            );
        }
        $this->ide = $ide;
        return $ide;
    }

    /**
     * Chave de acesso da NF-e referenciada BA02 pai BA01
     * tag NFe/infNFe/ide/NFref/refNFe
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagrefNFe(stdClass $std)
    {
        $possible = ['refNFe'];
        $std = $this->equilizeParameters($std, $possible);

        $num = $this->buildNFref();
        $refNFe = $this->dom->createElement("refNFe", $std->refNFe);

        // $refNFeSig = $this->dom->createElement("refNFeSig", str_pad((string)0, 44, "0", STR_PAD_LEFT) );

        $this->dom->appChild($this->aNFref[$num - 1], $refNFe);

        // $this->dom->appChild($this->aNFref[$num - 1], $refNFeSig);

        return $refNFe;
    }

    /**
     * Chave de acesso da NF-e referenciada zerada BA02A pai BA01
     * tag NFe/infNFe/ide/NFref/refNFeSig
     * @param  stdClass $std
     * @return DOMElement
     */

    public function tagrefNFeSing(stdClass $std)
    {
        $possible = ['refNFeSig'];

        $std = $this->equilizeParameters($std, $possible);

        $num = $this->buildNFref();

        // $refNFe = $this->dom->createElement("refNFe",  str_pad((string)0, 44, "0", STR_PAD_LEFT));

        $refNFeSig = $this->dom->createElement("refNFeSig", $std->refNFeSig);

        // $this->dom->appChild($this->aNFref[$num - 1], $refNFe);

        $this->dom->appChild($this->aNFref[$num - 1], $refNFeSig);

        return $refNFeSig;
    }

    /**
     * Informação da NF modelo 1/1A referenciada BA03 pai BA01
     * tag NFe/infNFe/ide/NFref/NF DOMNode
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagrefNF(stdClass $std)
    {
        $possible = ['cUF', 'AAMM', 'CNPJ', 'mod', 'serie', 'nNF'];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'BA03 <refNF> - ';
        $num = $this->buildNFref();
        $refNF = $this->dom->createElement("refNF");
        $this->dom->addChild(
            $refNF,
            "cUF",
            $std->cUF,
            true,
            $identificador . "Código da UF do emitente"
        );
        $this->dom->addChild(
            $refNF,
            "AAMM",
            $std->AAMM,
            true,
            $identificador . "Ano e Mês de emissão da NF-e"
        );
        $this->dom->addChild(
            $refNF,
            "CNPJ",
            $std->CNPJ,
            true,
            $identificador . "CNPJ do emitente"
        );
        $this->dom->addChild(
            $refNF,
            "mod",
            $std->mod,
            true,
            $identificador . "Modelo do Documento Fiscal"
        );
        $this->dom->addChild(
            $refNF,
            "serie",
            $std->serie,
            true,
            $identificador . "Série do Documento Fiscal"
        );
        $this->dom->addChild(
            $refNF,
            "nNF",
            $std->nNF,
            true,
            $identificador . "Número do Documento Fiscal"
        );
        $this->dom->appChild($this->aNFref[$num - 1], $refNF);
        return $refNF;
    }

    /**
     * Informações da NF de produtor rural referenciada BA10 pai BA01
     * tag NFe/infNFe/ide/NFref/refNFP
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagrefNFP(stdClass $std)
    {
        $possible = [
            'cUF',
            'AAMM',
            'CNPJ',
            'CPF',
            'IE',
            'mod',
            'serie',
            'nNF'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'BA10 <refNFP> - ';
        $num = $this->buildNFref();
        $refNFP = $this->dom->createElement("refNFP");
        $this->dom->addChild(
            $refNFP,
            "cUF",
            $std->cUF,
            true,
            $identificador . "Código da UF do emitente"
        );
        $this->dom->addChild(
            $refNFP,
            "AAMM",
            $std->AAMM,
            true,
            $identificador . "AAMM da emissão da NF de produtor"
        );
        $this->dom->addChild(
            $refNFP,
            "CNPJ",
            $std->CNPJ,
            false,
            $identificador . "Informar o CNPJ do emitente da NF de produtor"
        );
        $this->dom->addChild(
            $refNFP,
            "CPF",
            $std->CPF,
            false,
            $identificador . "Informar o CPF do emitente da NF de produtor"
        );
        $this->dom->addChild(
            $refNFP,
            "IE",
            $std->IE,
            true,
            $identificador . "Informar a IE do emitente da NF de Produtor ou o literal 'ISENTO'"
        );
        $this->dom->addChild(
            $refNFP,
            "mod",
            str_pad($std->mod, 2, '0', STR_PAD_LEFT),
            true,
            $identificador . "Modelo do Documento Fiscal"
        );
        $this->dom->addChild(
            $refNFP,
            "serie",
            $std->serie,
            true,
            $identificador . "Série do Documento Fiscal"
        );
        $this->dom->addChild(
            $refNFP,
            "nNF",
            $std->nNF,
            true,
            $identificador . "Número do Documento Fiscal"
        );
        $this->dom->appChild($this->aNFref[$num - 1], $refNFP);
        return $refNFP;
    }

    /**
     * Chave de acesso do CT-e referenciada BA19 pai BA01
     * tag NFe/infNFe/ide/NFref/refCTe
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagrefCTe(stdClass $std)
    {
        $possible = ['refCTe'];
        $std = $this->equilizeParameters($std, $possible);

        $num = $this->buildNFref();
        $refCTe = $this->dom->createElement("refCTe", $std->refCTe);
        $this->dom->appChild($this->aNFref[$num - 1], $refCTe);
        return $refCTe;
    }

    /**
     * Informações do Cupom Fiscal referenciado BA20 pai BA01
     * tag NFe/infNFe/ide/NFref/refECF
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagrefECF(stdClass $std)
    {
        $possible = ['mod', 'nECF', 'nCOO'];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'BA20 <refECF> - ';
        $num = $this->buildNFref();
        $refECF = $this->dom->createElement("refECF");
        $this->dom->addChild(
            $refECF,
            "mod",
            $std->mod,
            true,
            $identificador . "Modelo do Documento Fiscal"
        );
        $this->dom->addChild(
            $refECF,
            "nECF",
            str_pad($std->nECF, 3, '0', STR_PAD_LEFT),
            true,
            $identificador . "Número de ordem sequencial do ECF"
        );
        $this->dom->addChild(
            $refECF,
            "nCOO",
            str_pad($std->nCOO, 6, '0', STR_PAD_LEFT),
            true,
            $identificador . "Número do Contador de Ordem de Operação - COO"
        );
        $this->dom->appChild($this->aNFref[$num - 1], $refECF);
        return $refECF;
    }

    /**
     * Cria a tag gCompraGov
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagCompraGov(stdClass $std)
    {
        $possible = [
            'tpEnteGov',
            'pRedutor',
            'tpOperGov'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'BB <gCompraGov> - ';

        $gCompraGov = $this->dom->createElement("gCompraGov");

        $this->dom->addChild(
            $gCompraGov,
            "tpEnteGov",
            $std->tpEnteGov,
            true,
            $identificador . "Tipo do ente governamental"
        );
        $this->dom->addChild(
            $gCompraGov,
            "pRedutor",
            $std->pRedutor,
            true,
            $identificador . "Percentual redutor"
        );
        $this->dom->addChild(
            $gCompraGov,
            "tpOperGov",
            $std->tpOperGov,
            true,
            $identificador . "Tipo da operação governamental"
        );

        $this->gCompraGov = $gCompraGov;

        return $gCompraGov;
    }

    /**
     * add a tag gCompraGov->refDFeAnt
     * @param  stdClass $std
     * @return DOMElement
     */
    public function addCompraGovChave(stdClass $std)
    {
        $possible = [
            'refDFeAnt',
        ];

        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'BB05 <refDFeAnt> - ';

        $gCompraGov = $this->gCompraGov;

        if (is_null($gCompraGov))
            return false;

        $this->dom->addChild(
            $gCompraGov,
            "refDFeAnt",
            $std->refDFeAnt,
            true,
            $identificador . "Chave de acesso do documento fiscal anterior."
        );

        $this->gCompraGov = $gCompraGov;

        return $gCompraGov;
    }


    /**
     * Cria a tag gPagAntecipado
     * @param  Array [ StdClass $std]
     * @return DOMElement
     */

    public function tagPagAntecipado(array $aStd)
    {


        if (count($aStd) == 0) {
            return null;
        }

        $identificador = 'BC <gPagAntecipado> - ';

        $gPagAntecipado = $this->dom->createElement("gPagAntecipado");

        foreach ($aStd as $std) {

            $refNFe = $this->dom->createElement("refNFe", $std->refNFe);

            $refNFe->nodeValue = $std->refNFe;

            $this->dom->appChild($gPagAntecipado, $refNFe);
        }

        $this->gPagAntecipado = $gPagAntecipado;

        return $gPagAntecipado;
    }

    /**
     * Identificação do emitente da NF-e C01 pai A01
     * tag NFe/infNFe/emit
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagemit(stdClass $std)
    {
        $possible = [
            'xNome',
            'xFant',
            'IE',
            'IEST',
            'IM',
            'CNAE',
            'CRT',
            'CNPJ',
            'CPF',
            'tpRegimeIBSCBS',
            'ISUFEmit',
            'CPFAdicional',
            'CNPJAdicional',
            'cIndOpCN'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'C01 <emit> - ';
        $this->emit = $this->dom->createElement("emit");
        $this->dom->addChild(
            $this->emit,
            "CNPJ",
            Strings::onlyNumbers($std->CNPJ),
            false,
            $identificador . "CNPJ do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "CPF",
            Strings::onlyNumbers($std->CPF),
            false,
            $identificador . "CPF do remetente"
        );
        $this->dom->addChild(
            $this->emit,
            "xNome",
            Strings::replaceSpecialsChars(substr(trim($std->xNome), 0, 60)),
            true,
            $identificador . "Razão Social ou Nome do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "xFant",
            Strings::replaceSpecialsChars(substr(trim($std->xFant), 0, 60)),
            false,
            $identificador . "Nome fantasia do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "IE",
            Strings::onlyNumbers($std->IE),
            true,
            $identificador . "Inscrição Estadual do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "IEST",
            Strings::onlyNumbers($std->IEST),
            false,
            $identificador . "IE do Substituto Tributário do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "IM",
            $std->IM,
            false,
            $identificador . "Inscrição Municipal do Prestador de Serviço do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "CNAE",
            Strings::onlyNumbers($std->CNAE),
            false,
            $identificador . "CNAE fiscal do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "CRT",
            $std->CRT,
            true,
            $identificador . "Código de Regime Tributário do emitente"
        );
        $this->dom->addChild(
            $this->emit,
            "tpRegimeIBSCBS",
            $std->tpRegimeIBSCBS,
            false,
            $identificador . "Tipo de Regime de Apuração do IBS e da CBS"
        );
        $this->dom->addChild(
            $this->emit,
            "ISUFEmit",
            $std->ISUFEmit,
            false,
            $identificador . "Inscrição do emitente na Suframa"
        );
        if (!empty($std->CPFAdicional) || !empty($std->CNPJAdicional)) {
            $gIdentificacaoAdicional = $this->dom->createElement("gIdentificacaoAdicional");
            if (!empty($std->CPFAdicional)) {
                $this->dom->addChild(
                    $gIdentificacaoAdicional,
                    "CPFAdicional",
                    Strings::onlyNumbers($std->CPFAdicional),
                    true,
                    $identificador . "CPF Adicional do emitente"
                );
            } elseif (!empty($std->CNPJAdicional)) {
                $this->dom->addChild(
                    $gIdentificacaoAdicional,
                    "CNPJAdicional",
                    Strings::onlyNumbers($std->CNPJAdicional),
                    true,
                    $identificador . "CNPJ Adicional do emitente"
                );
            }
            $this->dom->appChild($this->emit, $gIdentificacaoAdicional, $identificador . "Grupo de Identificação Adicional");
        }
        if (!empty($std->cIndOpCN)) {
            $gContranotaPR = $this->dom->createElement("gContranotaPR");
            $this->dom->addChild(
                $gContranotaPR,
                "cIndOpCN",
                $std->cIndOpCN,
                true,
                $identificador . "Código do tipo de operação da contranota de produtor rural"
            );
            $this->dom->appChild($this->emit, $gContranotaPR, $identificador . "Grupo de informações de Contranota de Produtor Rural");
        }
        return $this->emit;
    }

    /**
     * Endereço do emitente C05 pai C01
     * tag NFe/infNFe/emit/endEmit
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagenderEmit(stdClass $std)
    {
        $possible = [
            'xLgr',
            'nro',
            'xCpl',
            'xBairro',
            'cMun',
            'xMun',
            'UF',
            'CEP',
            'cPais',
            'xPais',
            'fone'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'C05 <enderEmit> - ';
        $this->enderEmit = $this->dom->createElement("enderEmit");
        $this->dom->addChild(
            $this->enderEmit,
            "xLgr",
            Strings::replaceSpecialsChars(substr(trim($std->xLgr), 0, 60)),
            true,
            $identificador . "Logradouro do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "nro",
            Strings::replaceSpecialsChars(substr(trim($std->nro), 0, 60)),
            true,
            $identificador . "Número do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "xCpl",
            Strings::replaceSpecialsChars(substr(trim($std->xCpl), 0, 60)),
            false,
            $identificador . "Complemento do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "xBairro",
            Strings::replaceSpecialsChars(substr(trim($std->xBairro), 0, 60)),
            true,
            $identificador . "Bairro do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "cMun",
            Strings::onlyNumbers($std->cMun),
            true,
            $identificador . "Código do município do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "xMun",
            Strings::replaceSpecialsChars(substr(trim($std->xMun), 0, 60)),
            true,
            $identificador . "Nome do município do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "UF",
            strtoupper(trim($std->UF)),
            true,
            $identificador . "Sigla da UF do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "CEP",
            Strings::onlyNumbers($std->CEP),
            true,
            $identificador . "Código do CEP do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "cPais",
            Strings::onlyNumbers($std->cPais),
            false,
            $identificador . "Código do País do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "xPais",
            Strings::replaceSpecialsChars(substr(trim($std->xPais), 0, 60)),
            false,
            $identificador . "Nome do País do Endereço do emitente"
        );
        $this->dom->addChild(
            $this->enderEmit,
            "fone",
            trim($std->fone),
            false,
            $identificador . "Telefone do Endereço do emitente"
        );
        $node = $this->emit->getElementsByTagName("IE")->item(0);
        $this->emit->insertBefore($this->enderEmit, $node);
        return $this->enderEmit;
    }

    /** 
     * Cria tag avulsa
     * @param stdClass $std
     * @return DOMElement 
     */
    public function tagAvulsa(stdClass $std)
    {

        $possible = [
            'CNPJ',
            'xOrgao',
            'matr',
            'xAgente',
            'fone',
            'UF',
            'nDAR',
            'dEmi',
            'vDAR',
            'repEmi',
            'dPag',
        ];

        $std = $this->equilizeParameters($std, $possible);

        $this->avulsa = $this->dom->createElement("avulsa");

        $this->dom->addChild(
            $this->avulsa,
            "CNPJ",
            $std->CNPJ,
            true,
            "CNPJ do Órgão emissor"
        );

        $this->dom->addChild(
            $this->avulsa,
            "xOrgao",
            substr(trim($std->xOrgao), 0, 60),
            true,
            "Nome do Órgão emissor"
        );

        $this->dom->addChild(
            $this->avulsa,
            "matr",
            substr(trim($std->matr), 0, 60),
            true,
            "Matrícula do agente da receita responsável pela emissão"
        );

        $this->dom->addChild(
            $this->avulsa,
            "xAgente",
            substr(trim($std->xAgente), 0, 60),
            true,
            "Nome do agente da receita responsável pela emissão"
        );

        $this->dom->addChild(
            $this->avulsa,
            "fone",
            trim($std->fone),
            false,
            "Telefone do agente da receita responsável pela emissão"
        );

        $this->dom->addChild(
            $this->avulsa,
            "UF",
            strtoupper(trim($std->UF)),
            true,
            "Sigla da Unidade da Federação"
        );

        $this->dom->addChild(
            $this->avulsa,
            "nDAR",
            substr(trim($std->nDAR), 0, 60),
            false,
            "Número do Documento de Arrecadação de Receita"
        );

        $this->dom->addChild(
            $this->avulsa,
            "dEmi",
            $std->dEmi,
            false,
            "Data de emissão do DAR"
        );

        $this->dom->addChild(
            $this->avulsa,
            "vDAR",
            $std->vDAR,
            false,
            "Valor total do DAR"
        );

        $this->dom->addChild(
            $this->avulsa,
            "repEmi",
            $std->repEmi,
            true,
            "Repartição Fiscal emitente"
        );

        $this->dom->addChild(
            $this->avulsa,
            "dPag",
            $std->dPag,
            false,
            "Data do pagamento"
        );

        return $this->avulsa;
    }

    /**
     * Identificação do Destinatário da NF-e E01 pai A01
     * tag NFe/infNFe/dest (opcional para modelo 65)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagdest(stdClass $std)
    {
        $possible = [
            'xNome',
            'indIEDest',
            'IE',
            'ISUF',
            'IM',
            'email',
            'CNPJ',
            'CPF',
            'idEstrangeiro',
            'cCIBObra',
            'CPFAdicional',
            'CNPJAdicional'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'E01 <dest> - ';
        $flagNome = true; //marca se xNome é ou não obrigatório
        $temIE = $std->IE != '' && $std->IE != 'ISENTO'; // Tem inscrição municipal
        $this->dest = $this->dom->createElement("dest");
        if (!$temIE && $std->indIEDest == 1) {
            $std->indIEDest = 2;
        }

        if ($this->mod == '65') {
            $std->indIEDest = 9;
            if ($std->xNome == '') {
                $flagNome = false; //marca se xNome é ou não obrigatório
            }
        }
        $xNome = $std->xNome;
        if ($this->tpAmb == '2') {
            $xNome = 'NF-E EMITIDA EM AMBIENTE DE HOMOLOGACAO - SEM VALOR FISCAL';
            //a exigência do CNPJ 99999999000191 não existe mais
        }

        if (!empty($std->CNPJ)) {

            $this->dom->addChild(
                $this->dest,
                "CNPJ",
                $std->CNPJ,
                true,
                $identificador . "CNPJ do destinatário"
            );
        } elseif (!empty($std->CPF)) {

            $this->dom->addChild(
                $this->dest,
                "CPF",
                $std->CPF,
                true,
                $identificador . "CPF do destinatário"
            );
        } else {

            $this->dom->addChild(
                $this->dest,
                "idEstrangeiro",
                Strings::replaceSpecialsChars(substr(trim($std->idEstrangeiro), 0, 50)),
                true,
                $identificador . "Identificação do destinatário no caso de comprador estrangeiro"
            );
            $std->indIEDest = '9';
        }

        $this->dom->addChild(
            $this->dest,
            "xNome",
            Strings::replaceSpecialsChars(substr(trim($xNome), 0, 60)),
            $flagNome, //se mod 55 true ou mod 65 false
            $identificador . "Razão Social ou nome do destinatário"
        );
        $this->dom->addChild(
            $this->dest,
            "indIEDest",
            Strings::onlyNumbers($std->indIEDest),
            true,
            $identificador . "Indicador da IE do Destinatário"
        );
        if ($temIE) {
            $this->dom->addChild(
                $this->dest,
                "IE",
                $std->IE,
                true,
                $identificador . "Inscrição Estadual do Destinatário"
            );
        }
        $this->dom->addChild(
            $this->dest,
            "ISUF",
            Strings::onlyNumbers($std->ISUF),
            false,
            $identificador . "Inscrição na SUFRAMA do destinatário"
        );
        $this->dom->addChild(
            $this->dest,
            "IM",
            Strings::onlyNumbers($std->IM),
            false,
            $identificador . "Inscrição Municipal do Tomador do Serviço do destinatário"
        );
        $this->dom->addChild(
            $this->dest,
            "email",
            Strings::replaceSpecialsChars(substr(trim($std->email), 0, 60)),
            false,
            $identificador . "Email do destinatário"
        );
        $this->dom->addChild(
            $this->dest,
            "cCIBObra",
            $std->cCIBObra,
            false,
            $identificador . "Código do CIB-Obras ou número do CNO"
        );
        if (!empty($std->CPFAdicional) || !empty($std->CNPJAdicional)) {
            $gIdentificacaoAdicional = $this->dom->createElement("gIdentificacaoAdicional");
            if (!empty($std->CPFAdicional)) {
                $this->dom->addChild(
                    $gIdentificacaoAdicional,
                    "CPFAdicional",
                    Strings::onlyNumbers($std->CPFAdicional),
                    true,
                    $identificador . "CPF Adicional do destinatário"
                );
            } elseif (!empty($std->CNPJAdicional)) {
                $this->dom->addChild(
                    $gIdentificacaoAdicional,
                    "CNPJAdicional",
                    Strings::onlyNumbers($std->CNPJAdicional),
                    true,
                    $identificador . "CNPJ Adicional do destinatário"
                );
            }
            $this->dom->appChild($this->dest, $gIdentificacaoAdicional, $identificador . "Grupo de Identificação Adicional");
        }
        return $this->dest;
    }

    /**
     * Endereço do Destinatário da NF-e E05 pai E01
     * tag NFe/infNFe/dest/enderDest  (opcional para modelo 65)
     * Os dados do destinatário devem ser inseridos antes deste método
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagenderDest(stdClass $std)
    {
        $possible = [
            'xLgr',
            'nro',
            'xCpl',
            'xBairro',
            'cMun',
            'xMun',
            'UF',
            'CEP',
            'cPais',
            'xPais',
            'fone'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'E05 <enderDest> - ';
        if (empty($this->dest)) {
            throw new RuntimeException('A TAG dest deve ser criada antes do endereço do mesmo.');
        }
        $this->enderDest = $this->dom->createElement("enderDest");
        $this->dom->addChild(
            $this->enderDest,
            "xLgr",
            $std->xLgr,
            true,
            $identificador . "Logradouro do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "nro",
            $std->nro,
            true,
            $identificador . "Número do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "xCpl",
            $std->xCpl,
            false,
            $identificador . "Complemento do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "xBairro",
            $std->xBairro,
            true,
            $identificador . "Bairro do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "cMun",
            $std->cMun,
            true,
            $identificador . "Código do município do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "xMun",
            $std->xMun,
            true,
            $identificador . "Nome do município do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "UF",
            $std->UF,
            true,
            $identificador . "Sigla da UF do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "CEP",
            $std->CEP,
            false,
            $identificador . "Código do CEP do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "cPais",
            $std->cPais,
            false,
            $identificador . "Código do País do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "xPais",
            $std->xPais,
            false,
            $identificador . "Nome do País do Endereço do Destinatário"
        );
        $this->dom->addChild(
            $this->enderDest,
            "fone",
            $std->fone,
            false,
            $identificador . "Telefone do Endereço do Destinatário"
        );
        $node = $this->dest->getElementsByTagName("indIEDest")->item(0);
        if (!isset($node)) {
            $node = $this->dest->getElementsByTagName("IE")->item(0);
        }
        $this->dest->insertBefore($this->enderDest, $node);
        return $this->enderDest;
    }

    /**
     * Identificação do Local de retirada F01 pai A01
     * tag NFe/infNFe/retirada (opcional)
     * @param stdClass $std
     * @return DOMElement
     */

    public function tagretirada(stdClass $std)
    {
        $possible = [
            'xLgr',
            'nro',
            'xCpl',
            'xBairro',
            'cMun',
            'xMun',
            'UF',
            'CNPJ',
            'CPF',
            'xNome',
            'CEP',
            'cPais',
            'xPais',
            'fone',
            'email',
            'IE'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'F01 <retirada> - ';
        $this->retirada = $this->dom->createElement("retirada");
        $this->dom->addChild(
            $this->retirada,
            "CNPJ",
            $std->CNPJ,
            false,
            $identificador . "CNPJ do Cliente da Retirada"
        );
        $this->dom->addChild(
            $this->retirada,
            "CPF",
            $std->CPF,
            false,
            $identificador . "CPF do Cliente da Retirada"
        );

        $this->dom->addChild(
            $this->retirada,
            "xNome",
            $std->xNome,
            false,
            $identificador . "Razão Social ou Nome do Expedidor"
        );

        $this->dom->addChild(
            $this->retirada,
            "xLgr",
            $std->xLgr,
            true,
            $identificador . "Logradouro do Endereco do Cliente da Retirada"
        );
        $this->dom->addChild(
            $this->retirada,
            "nro",
            $std->nro,
            true,
            $identificador . "Número do Endereco do Cliente da Retirada"
        );
        $this->dom->addChild(
            $this->retirada,
            "xCpl",
            $std->xCpl,
            false,
            $identificador . "Complemento do Endereco do Cliente da Retirada"
        );
        $this->dom->addChild(
            $this->retirada,
            "xBairro",
            $std->xBairro,
            true,
            $identificador . "Bairro do Endereco do Cliente da Retirada"
        );
        $this->dom->addChild(
            $this->retirada,
            "cMun",
            $std->cMun,
            true,
            $identificador . "Código do município do Endereco do Cliente da Retirada"
        );
        $this->dom->addChild(
            $this->retirada,
            "xMun",
            $std->xMun,
            true,
            $identificador . "Nome do município do Endereco do Cliente da Retirada"
        );
        $this->dom->addChild(
            $this->retirada,
            "UF",
            $std->UF,
            true,
            $identificador . "Sigla da UF do Endereco do Cliente da Retirada"
        );

        $this->dom->addChild(
            $this->retirada,
            "CEP",
            $std->CEP,
            false,
            $identificador . "Código do CEP"
        );

        $this->dom->addChild(
            $this->retirada,
            "cPais",
            $std->cPais,
            false,
            $identificador . "Código do País"
        );

        $this->dom->addChild(
            $this->retirada,
            "xPais",
            $std->xPais,
            false,
            $identificador . "Nome do País"
        );

        $this->dom->addChild(
            $this->retirada,
            "fone",
            $std->fone,
            false,
            $identificador . "Telefone"
        );

        $this->dom->addChild(
            $this->retirada,
            "email",
            $std->email,
            false,
            $identificador . "Endereço de e-mail do Expedidor"
        );

        $this->dom->addChild(
            $this->retirada,
            "IE",
            $std->IE,
            false,
            $identificador . "Inscrição Estadual do Estabelecimento Expedidor"
        );

        return $this->retirada;
    }

    /**
     * Identificação do Local de entrega G01 pai A01
     * tag NFe/infNFe/entrega (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagentrega(stdClass $std)
    {
        $possible = [
            'xLgr',
            'nro',
            'xCpl',
            'xBairro',
            'cMun',
            'xMun',
            'UF',
            'CNPJ',
            'CPF',
            'xNome',
            'CEP',
            'cPais',
            'xPais',
            'fone',
            'email',
            'IE'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'G01 <entrega> - ';
        $this->entrega = $this->dom->createElement("entrega");

        if (empty($std->CPF)) {
            $this->dom->addChild(
                $this->entrega,
                "CNPJ",
                $std->CNPJ,
                true,
                $identificador . "CNPJ do Cliente da Entrega"
            );
        }

        $this->dom->addChild(
            $this->entrega,
            "CPF",
            $std->CPF,
            false,
            $identificador . "CPF do Cliente da Entrega"
        );

        $this->dom->addChild(
            $this->entrega,
            "xNome",
            $std->xNome,
            false,
            $identificador . "Razão Social ou Nome do Recebedor"
        );

        $this->dom->addChild(
            $this->entrega,
            "xLgr",
            $std->xLgr,
            true,
            $identificador . "Logradouro do Endereco do Cliente da Entrega"
        );
        $this->dom->addChild(
            $this->entrega,
            "nro",
            $std->nro,
            true,
            $identificador . "Número do Endereco do Cliente da Entrega"
        );
        $this->dom->addChild(
            $this->entrega,
            "xCpl",
            $std->xCpl,
            false,
            $identificador . "Complemento do Endereco do Cliente da Entrega"
        );
        $this->dom->addChild(
            $this->entrega,
            "xBairro",
            $std->xBairro,
            true,
            $identificador . "Bairro do Endereco do Cliente da Entrega"
        );
        $this->dom->addChild(
            $this->entrega,
            "cMun",
            $std->cMun,
            true,
            $identificador . "Código do município do Endereco do Cliente da Entrega"
        );
        $this->dom->addChild(
            $this->entrega,
            "xMun",
            $std->xMun,
            true,
            $identificador . "Nome do município do Endereco do Cliente da Entrega"
        );
        $this->dom->addChild(
            $this->entrega,
            "UF",
            $std->UF,
            true,
            $identificador . "Sigla da UF do Endereco do Cliente da Entrega"
        );

        $this->dom->addChild(
            $this->entrega,
            "CEP",
            $std->CEP,
            false,
            $identificador . "Código do CEP"
        );

        $this->dom->addChild(
            $this->entrega,
            "cPais",
            $std->cPais,
            false,
            $identificador . "Código do País"
        );

        $this->dom->addChild(
            $this->entrega,
            "xPais",
            $std->xPais,
            false,
            $identificador . "Nome do País"
        );

        $this->dom->addChild(
            $this->entrega,
            "fone",
            $std->fone,
            false,
            $identificador . "Telefone"
        );

        $this->dom->addChild(
            $this->entrega,
            "email",
            $std->email,
            false,
            $identificador . "Endereço de e-mail do Expedidor"
        );

        $this->dom->addChild(
            $this->entrega,
            "IE",
            $std->IE,
            false,
            $identificador . "Inscrição Estadual do Estabelecimento Expedidor"
        );

        return $this->entrega;
    }

    /**
     * Pessoas autorizadas para o download do XML da NF-e G50 pai A01
     * tag NFe/infNFe/autXML
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagautXML(stdClass $std)
    {
        $possible = ['CNPJ', 'CPF'];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'G50 <autXML> - ';
        $std->CNPJ = !empty($std->CNPJ) ? $std->CNPJ : null;
        $std->CPF = !empty($std->CPF) ? $std->CPF : null;
        $autXML = $this->dom->createElement("autXML");
        $this->dom->addChild(
            $autXML,
            "CNPJ",
            $std->CNPJ,
            false,
            $identificador . "CNPJ do Cliente Autorizado"
        );
        $this->dom->addChild(
            $autXML,
            "CPF",
            $std->CPF,
            false,
            $identificador . "CPF do Cliente Autorizado"
        );
        $this->aAutXML[] = $autXML;
        return $autXML;
    }

    /**
     * Informações adicionais do produto V01 pai H01
     * tag NFe/infNFe/det[]/infAdProd
     * @param stdClass $std
     * @return DOMElement
     */
    public function taginfAdProd(stdClass $std)
    {
        $possible = ['item', 'infAdProd'];
        $std = $this->equilizeParameters($std, $possible);

        $infAdProd = $this->dom->createElement(
            "infAdProd",
            Strings::replaceSpecialsChars(substr(trim($std->infAdProd), 0, 500))
        );
        $this->aInfAdProd[$std->item] = $infAdProd;
        return $infAdProd;
    }

    /**
     * Create tag vItem [H01]
     * H|item|infAdProd|vItem|
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagvItem(stdClass $std)
    {
        $possible = ['item', 'vItem'];
        $std = $this->equilizeParameters($std, $possible);

        $vItem = $this->dom->createElement("vItem");

        $vItem->nodeValue = $std->vItem;

        $this->aVItem[$std->item] = $vItem;

        return $vItem;
    }

    /**
     * Detalhamento de Produtos e Serviços I01 pai H01
     * tag NFe/infNFe/det[]/prod
     * NOTA: Ajustado para NT2016_002_v1.30
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagprod(stdClass $std)
    {
        $possible = [
            'item',
            'cProd',
            'cEAN',
            'xProd',
            'NCM',
            'cBenef',
            'EXTIPI',
            'nDPI',
            'CFOP',
            'uCom',
            'qCom',
            'vUnCom',
            'vProd',
            'vUnComLiq',
            'vProdLiq',
            'cEANTrib',
            'uTrib',
            'qTrib',
            'vUnTrib',
            'vFrete',
            'vSeg',
            'vDesc',
            'vOutro',
            'indTot',
            'xPed',
            'nItemPed',
            'nFCI',
            'cBarra',
            'cBarraTrib',
            'indBemMovelUsado',
            'cAtivSN',
            'tpCredPresIBSZFM',
        ];
        $std = $this->equilizeParameters($std, $possible);

        //totalizador

        try {

            if ($std->indTot == 1) {
                $this->stdTot->vProd += (float) $std->vProd;
            }

            $this->stdTot->vProd += (float) $std->vProd;
            $this->stdTot->vFrete += (float) $std->vFrete;
            $this->stdTot->vSeg += (float) $std->vSeg;
            $this->stdTot->vDesc += (float) $std->vDesc;
            $this->stdTot->vOutro += (float) $std->vOutro;
        } catch (\Exception $e) {
        }

        $cean = !empty($std->cEAN) ? trim(strtoupper($std->cEAN)) : '';
        $ceantrib = !empty($std->cEANTrib) ? trim(strtoupper($std->cEANTrib)) : '';
        //throw exception if not is Valid
        Gtin::isValid($cean);
        Gtin::isValid($ceantrib);

        $identificador = 'I01 <prod> - ';
        $prod = $this->dom->createElement("prod");
        $this->dom->addChild(
            $prod,
            "cProd",
            $std->cProd,
            true,
            $identificador . "[item $std->item] Código do produto ou serviço"
        );
        $this->dom->addChild(
            $prod,
            "cEAN",
            $cean,
            true,
            $identificador . "[item $std->item] GTIN (Global Trade Item Number) do produto, antigo "
                . "código EAN ou código de barras",
            true
        );

        $this->dom->addChild(
            $prod,
            "cBarra",
            $std->cBarra,
            false,
            $identificador . "[item $std->item] Codigo de barras diferente do padrão GTIN"
        );

        $xProd = $std->xProd;
        if ($this->tpAmb == '2' && $this->mod == '65') {
            $xProd = 'NOTA FISCAL EMITIDA EM AMBIENTE DE HOMOLOGACAO - SEM VALOR FISCAL';
        }
        $this->dom->addChild(
            $prod,
            "xProd",
            $xProd,
            true,
            $identificador . "[item $std->item] Descrição do produto ou serviço"
        );
        $this->dom->addChild(
            $prod,
            "NCM",
            $std->NCM,
            true,
            $identificador . "[item $std->item] Código NCM com 8 dígitos ou 2 dígitos (gênero)"
        );
        //incluido no layout 4.00
        $this->dom->addChild(
            $prod,
            "cBenef",
            $std->cBenef,
            false,
            $identificador . "[item $std->item] Código de Benefício Fiscal utilizado pela UF"
        );
        $this->dom->addChild(
            $prod,
            "tpCredPresIBSZFM",
            $std->tpCredPresIBSZFM,
            false,
            $identificador . "[item $std->item] Classificação para subapuração do IBS na ZFM"
        );
        $this->dom->addChild(
            $prod,
            "EXTIPI",
            $std->EXTIPI,
            false,
            $identificador . "[item $std->item] Preencher de acordo com o código EX da TIPI"
        );
        $this->dom->addChild(
            $prod,
            "nDPI",
            $std->nDPI,
            false,
            $identificador . "[item $std->item] Número do DPI - Demonstrativo de Produto Internado"
        );
        $this->dom->addChild(
            $prod,
            "CFOP",
            $std->CFOP,
            true,
            $identificador . "[item $std->item] Código Fiscal de Operações e Prestações"
        );
        $this->dom->addChild(
            $prod,
            "uCom",
            strtoupper(Strings::replaceSpecialsChars($std->uCom)),
            true,
            $identificador . "[item $std->item] Unidade Comercial do produto"
        );
        $this->dom->addChild(
            $prod,
            "qCom",
            $std->qCom,
            true,
            $identificador . "[item $std->item] Quantidade Comercial do produto"
        );
        $this->dom->addChild(
            $prod,
            "vUnCom",
            $std->vUnCom,
            true,
            $identificador . "[item $std->item] Valor Unitário de Comercialização do produto"
        );
        $this->dom->addChild(
            $prod,
            "vProd",
            $std->vProd,
            true,
            $identificador . "[item $std->item] Valor Total Bruto dos Produtos ou Serviços"
        );
        if (
            (isset($std->vUnComLiq) && $std->vUnComLiq !== '' && $std->vUnComLiq !== null) ||
            (isset($std->vProdLiq) && $std->vProdLiq !== '' && $std->vProdLiq !== null)
        ) {
            $this->dom->addChild(
                $prod,
                "vUnComLiq",
                $std->vUnComLiq,
                true,
                $identificador . "[item $std->item] Valor Líquido Unitário do Produto ou Serviço (sem tributos)"
            );
            $this->dom->addChild(
                $prod,
                "vProdLiq",
                $this->transformMoney($std->vProdLiq, 2, '.', ''),
                true,
                $identificador . "[item $std->item] Valor Líquido do Produto ou Serviço (sem tributos)"
            );
            if (!empty($std->vProdLiq)) {
                $this->stdTot->vProdLiqTot += (float) $std->vProdLiq;
            }
        }
        $this->dom->addChild(
            $prod,
            "cEANTrib",
            $ceantrib,
            true,
            $identificador . "[item $std->item] GTIN (Global Trade Item Number) da unidade tributável, antigo "
                . "código EAN ou código de barras",
            true
        );

        $this->dom->addChild(
            $prod,
            "cBarraTrib",
            $std->cBarraTrib,
            false,
            $identificador . "[item $std->item] Codigo de barras da unidade tributável diferente do padrão GTIN"
        );

        $this->dom->addChild(
            $prod,
            "uTrib",
            strtoupper(Strings::replaceSpecialsChars($std->uTrib)),
            true,
            $identificador . "[item $std->item] Unidade Tributável do produto"
        );
        $this->dom->addChild(
            $prod,
            "qTrib",
            $std->qTrib,
            true,
            $identificador . "[item $std->item] Quantidade Tributável do produto"
        );
        $this->dom->addChild(
            $prod,
            "vUnTrib",
            $std->vUnTrib,
            true,
            $identificador . "[item $std->item] Valor Unitário de tributação do produto"
        );
        $this->dom->addChild(
            $prod,
            "vFrete",
            $std->vFrete,
            false,
            $identificador . "[item $std->item] Valor Total do Frete"
        );
        $this->dom->addChild(
            $prod,
            "vSeg",
            $std->vSeg,
            false,
            $identificador . "[item $std->item] Valor Total do Seguro"
        );
        $this->dom->addChild(
            $prod,
            "vDesc",
            $std->vDesc,
            $std->vDesc ? true : false,
            $identificador . "[item $std->item] Valor do Desconto"
        );
        $this->dom->addChild(
            $prod,
            "vOutro",
            $std->vOutro,
            false,
            $identificador . "[item $std->item] Outras despesas acessórias"
        );
        $this->dom->addChild(
            $prod,
            "indTot",
            $std->indTot,
            true,
            $identificador . "[item $std->item] Indica se valor do Item (vProd) entra no valor total da NF-e (vProd)"
        );

        $this->dom->addChild(
            $prod,
            "indBemMovelUsado",
            $std->indBemMovelUsado,
            false,
            $identificador . "[item $std->item] Indicador de fornecimento de bem móvel usado"
        );

        $this->dom->addChild(
            $prod,
            "cAtivSN",
            $std->cAtivSN,
            false,
            $identificador . "[item $std->item] Código de atividade do Simples Nacional"
        );

        $this->dom->addChild(
            $prod,
            "xPed",
            $std->xPed,
            false,
            $identificador . "[item $std->item] Número do Pedido de Compra"
        );

        $this->dom->addChild(
            $prod,
            "nItemPed",
            $std->nItemPed,
            false,
            $identificador . "[item $std->item] Item do Pedido de Compra"
        );

        $this->dom->addChild(
            $prod,
            "nFCI",
            $std->nFCI,
            false,
            $identificador . "[item $std->item] Número de controle da FCI "
                . "Ficha de Conteúdo de Importação"
        );
        $this->aProd[$std->item] = $prod;
        return $prod;
    }

    /**
     * NVE NOMENCLATURA DE VALOR ADUANEIRO E ESTATÍSTICA
     * Podem ser até 8 NVE's por item
     *
     * @param stdClass $std
     *
     * @return DOMElement|null
     */
    public function tagNVE(stdClass $std)
    {
        $possible = ['item', 'NVE'];
        $std = $this->equilizeParameters($std, $possible);

        if ($std->NVE == '') {
            return null;
        }
        $nve = $this->dom->createElement("NVE", $std->NVE);
        $this->aNVE[$std->item][] = $nve;
        return $nve;
    }

    /**
     * Código Especificador da Substituição Tributária – CEST,
     * que identifica a mercadoria sujeita aos regimes de substituição
     * tributária e de antecipação do recolhimento do imposto.
     * vide NT2015.003  I05C pai
     * tag NFe/infNFe/det[item]/prod/CEST (opcional)
     * NOTA: Ajustado para NT2016_002_v1.30
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagCEST(stdClass $std)
    {
        $possible = ['item', 'CEST', 'indEscala', 'CNPJFab'];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'I05b <ctrltST> - ';
        $ctrltST = $this->dom->createElement("ctrltST");
        $this->dom->addChild(
            $ctrltST,
            "CEST",
            Strings::onlyNumbers($std->CEST),
            true,
            "$identificador [item $std->item] Numero CEST"
        );
        //incluido no layout 4.00
        $this->dom->addChild(
            $ctrltST,
            "indEscala",
            trim($std->indEscala),
            false,
            "$identificador [item $std->item] Indicador de Produção em escala relevante"
        );
        //incluido no layout 4.00
        $this->dom->addChild(
            $ctrltST,
            "CNPJFab",
            Strings::onlyNumbers($std->CNPJFab),
            false,
            "$identificador [item $std->item] CNPJ do Fabricante da Mercadoria,"
                . "obrigatório para produto em escala NÃO relevante."
        );
        $this->aCest[$std->item][] = $ctrltST;
        return $ctrltST;
    }


    /**
     *Grupo de informações sobre o CréditoPresumido  – gCred
     * tag NFe/infNFe/det[item]/prod/gCred (opcional)
     * NOTA: Ajustado para NT2025_002_v1.21
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagCred()
    {
        $possible = [
            'item',
            'cCredPresumido',
            'pCredPresumido',
            'vCredPresumido'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'I05d <gCred> - ';

        $gCred = $this->dom->createElement("gCred");

        $this->dom->addChild(
            $gCred,
            "cCredPresumido",
            $std->cCredPresumido,
            true,
            "$identificador [item $std->item] Código de Benefício Fiscal de Crédito Presumido na UF aplicado ao item"
        );

        $this->dom->addChild(
            $gCred,
            "pCredPresumido",
            $std->pCredPresumido,
            true,
            "$identificador [item $std->item] Alíquota do benefício fiscal de crédito presumido na UF aplicado ao item"
        );

        $this->dom->addChild(
            $gCred,
            "vCredPresumido",
            $std->vCredPresumido,
            true,
            "$identificador [item $std->item] Valor do crédito presumido na UF aplicado ao item"
        );

        if (isset($this->aProd[$std->item])) {

            $node = $this->aProd[$std->item]->getElementsByTagName("EXTIPI")->item(0);

            $isNode = $node ? true : false;

            if (!$isNode) {
                $node = $this->aProd[$std->item]->getElementsByTagName("tpCredPresIBSZFM")->item(0);

                $isNode = $node ? true : false;

                if (!$isNode) {
                    $node = $this->aProd[$std->item]->getElementsByTagName("CFOP")->item(0);
                }
            }

            if ($node) {
                $this->aProd[$std->item]->insertBefore($gCred, $node);
            }
        }

        return $gCred;
    }

    /**
     * Sequência XML de Valores Líquidos do Produto I11a pai I01
     * tag NFe/infNFe/det[item]/prod/vUnComLiq e vProdLiq
     * @param stdClass $std
     * @return void
     */
    public function tagProdLiq(stdClass $std)
    {
        $possible = [
            'item',
            'vUnComLiq',
            'vProdLiq'
        ];
        $std = $this->equilizeParameters($std, $possible);
        if (
            (!isset($std->vUnComLiq) || $std->vUnComLiq === '' || $std->vUnComLiq === null) &&
            (!isset($std->vProdLiq) || $std->vProdLiq === '' || $std->vProdLiq === null)
        ) {
            return;
        }
        if (isset($this->aProd[$std->item])) {
            $prod = $this->aProd[$std->item];

            // Valida se os nós ja existem e remove para evitar duplicidade
            $existingUnComLiq = $prod->getElementsByTagName("vUnComLiq");
            while ($existingUnComLiq->length > 0) {
                $prod->removeChild($existingUnComLiq->item(0));
            }
            $existingProdLiq = $prod->getElementsByTagName("vProdLiq");
            while ($existingProdLiq->length > 0) {
                $prod->removeChild($existingProdLiq->item(0));
            }

            if (!empty($std->vProdLiq)) {
                $this->stdTot->vProdLiqTot += (float) $std->vProdLiq;
            }

            $node = $prod->getElementsByTagName("cEANTrib")->item(0);

            $vUnComLiqNode = $this->dom->createElement("vUnComLiq", $std->vUnComLiq);
            $vProdLiqNode = $this->dom->createElement("vProdLiq", $this->transformMoney($std->vProdLiq, 2, '.', ''));

            if ($node) {
                $prod->insertBefore($vUnComLiqNode, $node);
                $prod->insertBefore($vProdLiqNode, $node);
            } else {
                $prod->appendChild($vUnComLiqNode);
                $prod->appendChild($vProdLiqNode);
            }
        }
    }

    /**
     * tag NFe/infNFe/det[item]/prod/nRECOPI
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagRECOPI(stdClass $std)
    {
        $possible = ['item', 'nRECOPI'];
        $std = $this->equilizeParameters($std, $possible);

        $recopi = $this->dom->createElement("nRECOPI", $std->nRECOPI);
        $this->aRECOPI[$std->item] = $recopi;
        return $recopi;
    }

    /**
     * Declaração de Importação I8 pai I01
     * tag NFe/infNFe/det[]/prod/DI
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagDI(stdClass $std)
    {
        $possible = [
            'item',
            'nDI',
            'dDI',
            'xLocDesemb',
            'UFDesemb',
            'dDesemb',
            'tpViaTransp',
            'vAFRMM',
            'tpIntermedio',
            'CNPJ',
            'UFTerceiro',
            'cExportador',
            'CPF',
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'I8 <DI> - ';
        $tDI = $this->dom->createElement("DI");
        $this->dom->addChild(
            $tDI,
            "nDI",
            $std->nDI,
            true,
            $identificador . "[item $std->item] Número do Documento de Importação (DI, DSI, DIRE, ...)"
        );
        $this->dom->addChild(
            $tDI,
            "dDI",
            $std->dDI,
            true,
            $identificador . "[item $std->item] Data de Registro do documento"
        );
        $this->dom->addChild(
            $tDI,
            "xLocDesemb",
            $std->xLocDesemb,
            true,
            $identificador . "[item $std->item] Local de desembaraço"
        );
        $this->dom->addChild(
            $tDI,
            "UFDesemb",
            $std->UFDesemb,
            true,
            $identificador . "[item $std->item] Sigla da UF onde ocorreu o Desembaraço Aduaneiro"
        );
        $this->dom->addChild(
            $tDI,
            "dDesemb",
            $std->dDesemb,
            true,
            $identificador . "[item $std->item] Data do Desembaraço Aduaneiro"
        );
        $this->dom->addChild(
            $tDI,
            "tpViaTransp",
            $std->tpViaTransp,
            true,
            $identificador . "[item $std->item] Via de transporte internacional "
                . "informada na Declaração de Importação (DI)"
        );
        $this->dom->addChild(
            $tDI,
            "vAFRMM",
            $std->vAFRMM,
            false,
            $identificador . "[item $std->item] Valor da AFRMM "
                . "- Adicional ao Frete para Renovação da Marinha Mercante"
        );
        $this->dom->addChild(
            $tDI,
            "tpIntermedio",
            $std->tpIntermedio,
            true,
            $identificador . "[item $std->item] Forma de importação quanto a intermediação"
        );
        $this->dom->addChild(
            $tDI,
            "CNPJ",
            $std->CNPJ,
            false,
            $identificador . "[item $std->item] CNPJ do adquirente ou do encomendante"
        );
        $this->dom->addChild(
            $tDI,
            "CPF",
            $std->CPF,
            false,
            $identificador . "[item $std->item] CPF do adquirente ou do encomendante"
        );
        $this->dom->addChild(
            $tDI,
            "UFTerceiro",
            $std->UFTerceiro,
            false,
            $identificador . "[item $std->item] Sigla da UF do adquirente ou do encomendante"
        );
        $this->dom->addChild(
            $tDI,
            "cExportador",
            $std->cExportador,
            true,
            $identificador . "[item $std->item] Código do Exportador"
        );
        $this->aDI[$std->item][$std->nDI] = $tDI;
        return $tDI;
    }

    /**
     * Adições I25 pai I18
     * tag NFe/infNFe/det[]/prod/DI/adi
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagadi(stdClass $std)
    {
        $possible = [
            'item',
            'nDI',
            'nAdicao',
            'nSeqAdic',
            'cFabricante',
            'vDescDI',
            'nDraw'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'I25 <adi> - ';
        $adi = $this->dom->createElement("adi");
        $this->dom->addChild(
            $adi,
            "nAdicao",
            $std->nAdicao,
            false,
            $identificador . "[item $std->item] Número da Adição"
        );
        $this->dom->addChild(
            $adi,
            "nSeqAdic",
            $std->nSeqAdic,
            true,
            $identificador . "[item $std->item] Número sequencial do item dentro da Adição"
        );
        $this->dom->addChild(
            $adi,
            "cFabricante",
            $std->cFabricante,
            true,
            $identificador . "[item $std->item] Código do fabricante estrangeiro"
        );
        $this->dom->addChild(
            $adi,
            "vDescDI",
            $this->conditionalNumberFormatting($std->vDescDI),
            false,
            $identificador . "[item $std->item] Valor do desconto do item da DI Adição"
        );
        $this->dom->addChild(
            $adi,
            "nDraw",
            $std->nDraw,
            false,
            $identificador . "[item $std->item] Número do ato concessório de Drawback"
        );
        $this->aAdi[$std->item][$std->nDI][] = $adi;
        //colocar a adi em seu DI respectivo
        $nodeDI = $this->aDI[$std->item][$std->nDI];
        $this->dom->appChild($nodeDI, $adi);
        $this->aDI[$std->item][$std->nDI] = $nodeDI;
        return $adi;
    }

    /**
     * Grupo de informações de exportação para o item I50 pai I01
     * tag NFe/infNFe/det[]/prod/detExport
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagdetExport(stdClass $std)
    {
        $possible = [
            'item',
            'nDraw'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'I50 <detExport> - ';
        $detExport = $this->dom->createElement("detExport");
        $this->dom->addChild(
            $detExport,
            "nDraw",
            Strings::onlyNumbers($std->nDraw),
            false,
            $identificador . "[item $std->item] Número do ato concessório de Drawback"
        );
        $this->aDetExport[$std->item][] = $detExport;
        return $detExport;
    }

    /**
     * Grupo de informações de exportação para o item I52 pai I52
     * tag NFe/infNFe/det[]/prod/detExport
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagdetExportInd(stdClass $std)
    {
        $possible = [
            'item',
            'nRE',
            'chNFe',
            'qExport'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'I52 <exportInd> - ';
        $exportInd = $this->dom->createElement("exportInd");
        $this->dom->addChild(
            $exportInd,
            "nRE",
            Strings::onlyNumbers($std->nRE),
            true,
            $identificador . "[item $std->item] Número do Registro de Exportação"
        );
        $this->dom->addChild(
            $exportInd,
            "chNFe",
            Strings::onlyNumbers($std->chNFe),
            true,
            $identificador . "[item $std->item] Chave de Acesso da NF-e recebida para exportação"
        );
        $this->dom->addChild(
            $exportInd,
            "qExport",
            $std->qExport,
            true,
            $identificador . "[item $std->item] Quantidade do item realmente exportado"
        );
        //obtem o ultimo detExport
        $nDE = count($this->aDetExport[$std->item]) - 1;
        if ($nDE < 0) {
            throw new RuntimeException('A TAG detExportInd deve ser criada depois da detExport, pois pertence a ela.');
        }
        //$this->aExportInd[$std->item][$nDE][] = $exportInd;
        //colocar a exportInd em seu DetExport respectivo
        $nodeDetExport = $this->aDetExport[$std->item][$nDE];
        $this->dom->appChild($nodeDetExport, $exportInd);
        $this->aDetExport[$std->item][$nDE] = $nodeDetExport;
        return $exportInd;
    }

    /**
     * Rastreabilidade do produto podem ser até 500 por item TAG I80 pai I01
     * NOTA: Ajustado para NT2016_002_v1.00
     * tag NFe/infNFe/det[]/prod/rastro
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagRastro(stdClass $std)
    {
        $possible = [
            'item',
            'nLote',
            'qLote',
            'dFab',
            'dVal',
            'cAgreg'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'I80 <rastro> - ';
        $rastro = $this->dom->createElement("rastro");
        $this->dom->addChild(
            $rastro,
            "nLote",
            substr(trim($std->nLote), 0, 20),
            true,
            $identificador . "[item $std->item] Número do lote"
        );
        $this->dom->addChild(
            $rastro,
            "qLote",
            $this->transformMoney($std->qLote, 3, '.', ''),
            true,
            $identificador . "[item $std->item] Quantidade do lote"
        );
        $this->dom->addChild(
            $rastro,
            "dFab",
            trim($std->dFab),
            true,
            $identificador . "[item $std->item] Data de fabricação"
        );
        $this->dom->addChild(
            $rastro,
            "dVal",
            trim($std->dVal),
            true,
            $identificador . "[item $std->item] Data da validade"
        );
        $this->dom->addChild(
            $rastro,
            "cAgreg",
            Strings::onlyNumbers($std->cAgreg),
            false,
            $identificador . "[item $std->item] Código de Agregação"
        );
        $this->aRastro[$std->item][] = $rastro;
        return $rastro;
    }

    public function taginfProdNFF(stdClass $std)
    {
        $possible = [
            'item',
            'cProdFisco',
            'cOperNFF'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $infProdNFF = $this->dom->createElement("infProdNFF");

        $identificador = 'I81 <infProdNFF> - ';

        $this->dom->addChild(
            $infProdNFF,
            "cProdFisco",
            $std->cProdFisco,
            true,
            "$identificador [item $std->item] Código do produto ou serviço na NF-F"
        );

        $this->dom->addChild(
            $infProdNFF,
            "cOperNFF",
            $std->cOperNFF,
            true,
            "$identificador [item $std->item] Código da operação selecionada na NFF e relacionada ao item"
        );

        $this->aInfProdNFF[$std->item] = $infProdNFF;

        return $infProdNFF;
    }

    /**
     * Cria tag infProdEmb
     * Informações mais detalhadas do produto (usada na NFF)
     * tag NFe/infNFe/det[]/prod/infProdEmb (opcional)
     * 
     */

    public function taginfProdEmb(stdClass $std)
    {

        $possible = [
            'item',
            'xEmb',
            'qVolEmb',
            'uEmb',
        ];

        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'I82 <infProdEmb> - ';

        $infProdEmb = $this->dom->createElement("infProdEmb");

        $this->dom->addChild(
            $infProdEmb,
            "xEmb",
            $std->xEmb,
            true,
            "$identificador [item $std->item] Descrição da embalagem"
        );

        $this->dom->addChild(
            $infProdEmb,
            "qVolEmb",
            $std->qVolEmb,
            true,
            "$identificador [item $std->item] Quantidade de volumes da embalagem"
        );

        $this->dom->addChild(
            $infProdEmb,
            "uEmb",
            $std->uEmb,
            true,
            "$identificador [item $std->item] Unidade de medida da embalagem"
        );

        $this->aInfProdEmb[$std->item] = $infProdEmb;

        return $infProdEmb;
    }

    /**
     * Detalhamento de Veículos novos J01 pai I90
     * tag NFe/infNFe/det[]/prod/veicProd (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagveicProd(stdClass $std)
    {
        $possible = [
            'item',
            'tpOp',
            'chassi',
            'cCor',
            'xCor',
            'pot',
            'cilin',
            'pesoL',
            'pesoB',
            'nSerie',
            'tpComb',
            'nMotor',
            'CMT',
            'dist',
            'anoMod',
            'anoFab',
            'tpPint',
            'tpVeic',
            'espVeic',
            'VIN',
            'condVeic',
            'cMod',
            'cCorDENATRAN',
            'lota',
            'tpRest'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'J01 <veicProd> - ';
        $veicProd = $this->dom->createElement("veicProd");
        $this->dom->addChild(
            $veicProd,
            "tpOp",
            $std->tpOp,
            true,
            "$identificador [item $std->item] Tipo da operação do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "chassi",
            $std->chassi,
            true,
            "$identificador [item $std->item] Chassi do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "cCor",
            $std->cCor,
            true,
            "$identificador [item $std->item] Cor do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "xCor",
            $std->xCor,
            true,
            "$identificador [item $std->item] Descrição da Cor do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "pot",
            $std->pot,
            true,
            "$identificador [item $std->item] Potência Motor (CV) do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "cilin",
            $std->cilin,
            true,
            "$identificador [item $std->item] Cilindradas do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "pesoL",
            $std->pesoL,
            true,
            "$identificador [item $std->item] Peso Líquido do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "pesoB",
            $std->pesoB,
            true,
            "$identificador [item $std->item] Peso Bruto do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "nSerie",
            $std->nSerie,
            true,
            "$identificador [item $std->item] Serial (série) do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "tpComb",
            $std->tpComb,
            true,
            "$identificador [item $std->item] Tipo de combustível do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "nMotor",
            $std->nMotor,
            true,
            "$identificador [item $std->item] Número de Motor do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "CMT",
            $std->CMT,
            true,
            "$identificador [item $std->item] Capacidade Máxima de Tração do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "dist",
            $std->dist,
            true,
            "$identificador [item $std->item] Distância entre eixos do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "anoMod",
            $std->anoMod,
            true,
            "$identificador [item $std->item] Ano Modelo de Fabricação do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "anoFab",
            $std->anoFab,
            true,
            "$identificador [item $std->item] Ano de Fabricação do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "tpPint",
            $std->tpPint,
            true,
            "$identificador [item $std->item] Tipo de Pintura do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "tpVeic",
            $std->tpVeic,
            true,
            "$identificador [item $std->item] Tipo de Veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "espVeic",
            $std->espVeic,
            true,
            "$identificador [item $std->item] Espécie de Veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "VIN",
            $std->VIN,
            true,
            "$identificador [item $std->item] Condição do VIN do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "condVeic",
            $std->condVeic,
            true,
            "$identificador [item $std->item] Condição do Veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "cMod",
            $std->cMod,
            true,
            "$identificador [item $std->item] Código Marca Modelo do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "cCorDENATRAN",
            $std->cCorDENATRAN,
            true,
            "$identificador [item $std->item] Código da Cor do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "lota",
            $std->lota,
            true,
            "$identificador [item $std->item] Capacidade máxima de lotação do veículo"
        );
        $this->dom->addChild(
            $veicProd,
            "tpRest",
            $std->tpRest,
            true,
            "$identificador [item $std->item] Restrição do veículo"
        );
        $this->aVeicProd[$std->item] = $veicProd;
        return $veicProd;
    }

    /**
     * Detalhamento de medicamentos K01 pai I90
     * NOTA: Ajustado para NT2016_002_v1.00
     * tag NFe/infNFe/det[]/prod/med (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagmed(stdClass $std)
    {
        $possible = [
            'item',
            'nLote',
            'qLote',
            'dFab',
            'dVal',
            'vPMC',
            'cProdANVISA',
            'xMotivoIsencao'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'K01 <med> - ';
        $med = $this->dom->createElement("med");
        //incluso no layout 4.00
        $this->dom->addChild(
            $med,
            "cProdANVISA",
            $std->cProdANVISA,
            false,
            "$identificador [item $std->item] Numero ANVISA"
        );

        $this->dom->addChild(
            $med,
            "xMotivoIsencao",
            $std->xMotivoIsencao,
            false,
            "$identificador [item $std->item] Motivo da isenção da ANVISA"
        );

        // //removido no layout 4.00
        // $this->dom->addChild(
        //     $med,
        //     "nLote",
        //     $std->nLote,
        //     false,
        //     "$identificador [item $std->item] Número do Lote de medicamentos ou de matérias-primas farmacêuticas"
        // );
        //removido no layout 4.00
        // $this->dom->addChild(
        //     $med,
        //     "qLote",
        //     $std->qLote,
        //     false,
        //     "$identificador [item $std->item] Quantidade de produto no Lote de medicamentos "
        //     . "ou de matérias-primas farmacêuticas"
        // );
        //removido no layout 4.00
        // $this->dom->addChild(
        //     $med,
        //     "dFab",
        //     $std->dFab,
        //     false,
        //     "$identificador [item $std->item] Data de fabricação"
        // );
        //removido no layout 4.00
        // $this->dom->addChild(
        //     $med,
        //     "dVal",
        //     $std->dVal,
        //     false,
        //     "$identificador [item $std->item] Data de validade"
        // );
        $this->dom->addChild(
            $med,
            "vPMC",
            $this->transformMoney($std->vPMC, 2, '.', ''),
            true,
            "$identificador [item $std->item] Preço máximo consumidor"
        );
        $this->aMed[$std->item] = $med;
        return $med;
    }

    /**
     * Detalhamento de armas L01 pai I90
     * tag NFe/infNFe/det[]/prod/arma (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagarma(stdClass $std)
    {
        $possible = [
            'item',
            'nAR',
            'tpArma',
            'nSerie',
            'nCano',
            'descr'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'L01 <arma> - ';
        $arma = $this->dom->createElement("arma");
        $this->dom->addChild(
            $arma,
            "tpArma",
            $std->tpArma,
            true,
            "$identificador [item $std->item] Indicador do tipo de arma de fogo"
        );
        $this->dom->addChild(
            $arma,
            "nSerie",
            $std->nSerie,
            true,
            "$identificador [item $std->item] Número de série da arma"
        );
        $this->dom->addChild(
            $arma,
            "nCano",
            $std->nCano,
            true,
            "$identificador [item $std->item] Número de série do cano"
        );
        $this->dom->addChild(
            $arma,
            "descr",
            $std->descr,
            true,
            "$identificador [item $std->item] Descrição completa da arma, compreendendo: calibre, marca, capacidade, "
                . "tipo de funcionamento, comprimento e demais elementos que "
                . "permitam a sua perfeita identificação."
        );
        $this->aArma[$std->item][$std->nAR] = $arma;
        return $arma;
    }

    /**
     * Detalhamento de combustiveis L101 pai I90
     * tag NFe/infNFe/det[]/prod/comb (opcional)
     * LA|cProdANP|pMixGN|CODIF|qTemp|UFCons|
     *
     * NOTA: Ajustado para NT2016_002_v1.30
     * LA|cProdANP|descANP|pGLP|pGNn|pGNi|vPart|CODIF|qTemp|UFCons|
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagcomb(stdClass $std)
    {
        $possible = [
            'item',
            'cProdANP',
            'pMixGN',
            'descANP',
            'pGLP',
            'pGNn',
            'pGNi',
            'vPart',
            'CODIF',
            'qTemp',
            'UFCons',
            'qBCProd',
            'vAliqProd',
            'vCIDE',
            'pBio'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'L101 <comb> - ';
        $comb = $this->dom->createElement("comb");
        $this->dom->addChild(
            $comb,
            "cProdANP",
            $std->cProdANP,
            true,
            "$identificador [item $std->item] Código de produto da ANP"
        );

        $this->dom->addChild(
            $comb,
            "descANP",
            $std->descANP,
            false,
            "$identificador [item $std->item] Utilizar a descrição de produtos do "
                . "Sistema de Informações de Movimentação de Produtos - "
                . "SIMP (http://www.anp.gov.br/simp/"
        );

        //removido do layout 4.00
        // $this->dom->addChild(
        //     $comb,
        //     "pMixGN",
        //     $std->pMixGN,
        //     false,
        //     "$identificador [item $std->item] Percentual de Gás Natural para o produto GLP (cProdANP=210203001)"
        // );

        //incluso no layout 4.00
        $this->dom->addChild(
            $comb,
            "pGLP",
            $std->pGLP,
            false,
            "$identificador [item $std->item] Percentual do GLP derivado do "
                . "petróleo no produto GLP (cProdANP=210203001) 1v4"
        );
        //incluso no layout 4.00
        $this->dom->addChild(
            $comb,
            "pGNn",
            $std->pGNn,
            false,
            "$identificador [item $std->item] Percentual de Gás Natural Nacional"
                . " – GLGNn para o produto GLP (cProdANP=210203001) 1v4"
        );
        //incluso no layout 4.00
        $this->dom->addChild(
            $comb,
            "pGNi",
            $std->pGNi,
            false,
            "$identificador [item $std->item] Percentual de Gás Natural Importado"
                . " – GLGNi para o produto GLP (cProdANP=210203001) 1v4"
        );
        //incluso no layout 4.00
        $std->vPart = !empty($std->vPart) ? $std->vPart : null;
        $this->dom->addChild(
            $comb,
            "vPart",
            $std->vPart,
            false,
            "$identificador [item $std->item] Valor de partida (cProdANP=210203001) "
        );
        $this->dom->addChild(
            $comb,
            "CODIF",
            $std->CODIF,
            false,
            "[item $std->item] Código de autorização / registro do CODIF"
        );
        $this->dom->addChild(
            $comb,
            "qTemp",
            $std->qTemp,
            false,
            "$identificador [item $std->item] Quantidade de combustível faturada à temperatura ambiente."
        );
        $this->dom->addChild(
            $comb,
            "UFCons",
            $std->UFCons,
            true,
            "[item $std->item] Sigla da UF de consumo"
        );
        if ($std->qBCProd != "") {
            $tagCIDE = $this->dom->createElement("CIDE");
            $this->dom->addChild(
                $tagCIDE,
                "qBCProd",
                $std->qBCProd,
                true,
                "$identificador [item $std->item] BC da CIDE"
            );
            $this->dom->addChild(
                $tagCIDE,
                "vAliqProd",
                $std->vAliqProd,
                true,
                "$identificador [item $std->item] Valor da alíquota da CIDE"
            );
            $this->dom->addChild(
                $tagCIDE,
                "vCIDE",
                $std->vCIDE,
                true,
                "$identificador [item $std->item] Valor da CIDE"
            );
            $this->dom->appChild($comb, $tagCIDE);
        }

        //NT 2023.01 1.20
        $this->dom->addChild(
            $comb,
            "pBio",
            $std->pBio,
            false,
            "$identificador [item $std->item] Percentual do índice de mistura do Biodiesel (B100) no Óleo Diesel B instituído pelo órgão regulamentador"
        );

        $this->aComb[$std->item] = $comb;
        return $comb;
    }

    /**
     * informações relacionadas com as operações de combustíveis, subgrupo de
     * encerrante que permite o controle sobre as operações de venda de combustíveis
     * LA11 pai LA01
     * tag NFe/infNFe/det[]/prod/comb/encerrante (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagencerrante(stdClass $std)
    {
        $possible = [
            'item',
            'nBico',
            'nBomba',
            'nTanque',
            'vEncIni',
            'vEncFin',
        ];
        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'LA11 <encerrante> - ';
        $encerrante = $this->dom->createElement("encerrante");
        $this->dom->addChild(
            $encerrante,
            "nBico",
            $std->nBico,
            true,
            "$identificador [item $std->item] Número de identificação do bico utilizado no abastecimento"
        );
        $this->dom->addChild(
            $encerrante,
            "nBomba",
            $std->nBomba,
            false,
            "$identificador [item $std->item] Número de identificação da bomba ao qual o bico está interligado"
        );
        $this->dom->addChild(
            $encerrante,
            "nTanque",
            $std->nTanque,
            true,
            "$identificador [item $std->item] Número de identificação do tanque ao qual o bico está interligado"
        );
        $this->dom->addChild(
            $encerrante,
            "vEncIni",
            $std->vEncIni,
            true,
            "$identificador [item $std->item] Valor do Encerrante no início do abastecimento"
        );
        $this->dom->addChild(
            $encerrante,
            "vEncFin",
            $std->vEncFin,
            true,
            "$identificador [item $std->item] Valor do Encerrante no final do abastecimento"
        );

        $this->aEncerrante[$std->item] = $encerrante;
        return $encerrante;
    }

    /**
     * Grupo indicador da origem do combustível
     * encerrante que permite o controle sobre as operações de venda de combustíveis
     * LA18 pai LA01
     * tag NFe/infNFe/det[]/prod/comb/origComb[]
     *
     * NOTA: Adicionado para NT2023_0001_v1.10
     */
    public function tagorigComb(stdClass $std)
    {
        $possible = [
            'item',
            'indImport',
            'cUFOrig',
            'pOrig'
        ];
        $std = $this->equilizeParameters($std, $possible);
        $identificador = 'LA18 <origComb> - ';
        $origComb = $this->dom->createElement("origComb");
        $this->dom->addChild(
            $origComb,
            "indImport",
            $std->indImport,
            true,
            "$identificador [item $std->item] Indicador de importação"
        );
        $this->dom->addChild(
            $origComb,
            "cUFOrig",
            $std->cUFOrig,
            true,
            "$identificador [item $std->item] Código da UF"
        );
        $this->dom->addChild(
            $origComb,
            "pOrig",
            $this->conditionalNumberFormatting($std->pOrig, 4),
            true,
            "$identificador [item $std->item] Percentual originário para a UF"
        );
        $this->aOrigComb[$std->item][] = $origComb;
        return $origComb;
    }

    /**
     * Impostos com o valor total tributado M01 pai H01
     * tag NFe/infNFe/det[]/imposto
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagimposto(stdClass $std)
    {
        $possible = ['item', 'vTotTrib'];
        $std = $this->equilizeParameters($std, $possible);

        //totalizador dos valores dos itens
        try {
            $this->stdTot->vTotTrib += (float) $std->vTotTrib;
        } catch (\Exception $e) {
        }

        $identificador = 'M01 <imposto> - ';
        $imposto = $this->dom->createElement("imposto");
        $this->dom->addChild(
            $imposto,
            "vTotTrib",
            $std->vTotTrib,
            false,
            "$identificador [item $std->item] Valor aproximado total de tributos federais, estaduais e municipais."
        );
        $this->aImposto[$std->item] = $imposto;
        return $imposto;
    }

    /**
     * Informações do ICMS da Operação própria e ST N01 pai M01
     * tag NFe/infNFe/det[]/imposto/ICMS
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagICMS(stdClass $std)
    {
        $possible = [
            'item',
            'orig',
            'CST',
            'modBC',
            'vBC',
            'pICMS',
            'vICMS',
            'pFCP',
            'vFCP',
            'vBCFCP',
            'modBCST',
            'pMVAST',
            'pRedBCST',
            'vBCST',
            'pICMSST',
            'vICMSST',
            'vBCFCPST',
            'pFCPST',
            'vFCPST',
            'vICMSDeson',
            'motDesICMS',
            'pRedBC',
            'vICMSOp',
            'pDif',
            'vICMSDif',
            'vBCSTRet',
            'pST',
            'vICMSSTRet',
            'vBCFCPSTRet',
            'pFCPSTRet',
            'vFCPSTRet',
            'pRedBCEfet',
            'vBCEfet',
            'pICMSEfet',
            'vICMSEfet',
            'vICMSSubstituto',
            'vICMSSTDeson',
            'motDesICMSST',
            'pFCPDif',
            'vFCPDif',
            'vFCPEfet',
            'pRedAdRem',
            'qBCMono',
            'adRemiICMS',
            'vICMSMono',
            'vICMSMonoOp',
            'adRemICMSReten',
            'vICMSMonoReten',
            'vICMSMonoDif',
            'vICMSMonoRet',
            'motRedAdRem',
            'indDeduzDeson',
            'cBenefRBC',
            'pFCPDif',
            'vFCPDif',
            'vFCPEfet',
            'qBCMonoDif',
            'adRemICMSDif',
        ];

        $std = $this->equilizeParameters($std, $possible);
        //totalizador

        try {

            $this->stdTot->vBC += (float) !empty($std->vBC) ? $std->vBC : 0;
            $this->stdTot->vICMS += (float) !empty($std->vICMS) ? $std->vICMS : 0;
            $this->stdTot->vICMSDeson += (float) !empty($std->vICMSDeson) ? $std->vICMSDeson : 0;
            $this->stdTot->vBCST += (float) !empty($std->vBCST) ? $std->vBCST : 0;
            $this->stdTot->vST += (float) !empty($std->vICMSST) ? $std->vICMSST : 0;

            $this->stdTot->vFCP += (float) !empty($std->vFCP) ? $std->vFCP : 0;
            $this->stdTot->vFCPST += (float) !empty($std->vFCPST) ? $std->vFCPST : 0;
            $this->stdTot->vFCPSTRet += (float) !empty($std->vFCPSTRet) ? $std->vFCPSTRet : 0;
        } catch (\Exception $e) {
        }

        $identificador = 'N01 <ICMSxx> - ';
        switch ($std->CST) {
            case '00':

                try {

                    $this->stdTot->vBC += (float) !empty($std->vBC) ? $std->vBC : 0;
                    $this->stdTot->vICMS += (float) !empty($std->vICMS) ? $std->vICMS : 0;
                } catch (\Exception $e) {
                }

                $icms = $this->dom->createElement("ICMS00");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 00"
                );
                $this->dom->addChild(
                    $icms,
                    'modBC',
                    $std->modBC,
                    true,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'vBC',
                    $std->vBC,
                    true,
                    "$identificador [item $std->item] Valor da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMS',
                    $std->pICMS,
                    true,
                    "$identificador [item $std->item] Alíquota do imposto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMS',
                    $std->vICMS,
                    true,
                    "$identificador [item $std->item] Valor do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCP',
                    $std->pFCP,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP)"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCP',
                    $std->vFCP,
                    false,
                    "$identificador [item $std->item] Valor do Fundo de Combate "
                        . "à Pobreza (FCP)"
                );
                break;
            case '02':
                $this->stdTot->qBCMono += (float) !empty($std->qBCMono) ? $std->qBCMono : 0;
                $this->stdTot->vICMSMono += (float) !empty($std->vICMSMono) ? $std->vICMSMono : 0;

                $icms = $this->dom->createElement("ICMS02");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 02"
                );
                $this->dom->addChild(
                    $icms,
                    'qBCMono',
                    $this->conditionalNumberFormatting($std->qBCMono, 4),
                    false,
                    "$identificador [item $std->item] Quantidade tributada"
                );
                $this->dom->addChild(
                    $icms,
                    'adRemICMS',
                    $this->conditionalNumberFormatting($std->adRemICMS, 4),
                    true,
                    "$identificador [item $std->item] Alíquota ad rem do imposto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSMono',
                    $this->conditionalNumberFormatting($std->vICMSMono),
                    true,
                    "$identificador [item $std->item] Valor do ICMS próprio"
                );
                break;
            case '10':

                try {

                    $this->stdTot->vBC += (float) !empty($std->vBC) ? $std->vBC : 0;
                    $this->stdTot->vICMS += (float) !empty($std->vICMS) ? $std->vICMS : 0;
                    $this->stdTot->vBCST += (float) !empty($std->vBCST) ? $std->vBCST : 0;
                    $this->stdTot->vST += (float) !empty($std->vICMSST) ? $std->vICMSST : 0;
                } catch (\Exception $e) {
                }


                $icms = $this->dom->createElement("ICMS10");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 10"
                );
                $this->dom->addChild(
                    $icms,
                    'modBC',
                    $std->modBC,
                    true,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'vBC',
                    $std->vBC,
                    true,
                    "$identificador [item $std->item] Valor da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMS',
                    $std->pICMS,
                    true,
                    "$identificador [item $std->item] Alíquota do imposto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMS',
                    $std->vICMS,
                    true,
                    "$identificador [item $std->item] Valor do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCP',
                    $std->vBCFCP,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCP',
                    $std->pFCP,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP)"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCP',
                    $std->vFCP,
                    false,
                    "$identificador [item $std->item] Valor do FCP"
                );
                $this->dom->addChild(
                    $icms,
                    'modBCST',
                    $std->modBCST,
                    true,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pMVAST',
                    $std->pMVAST,
                    false,
                    "$identificador [item $std->item] Percentual da margem de valor Adicionado do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBCST',
                    $std->pRedBCST,
                    false,
                    "$identificador [item $std->item] Percentual da Redução de BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCST',
                    $std->vBCST,
                    true,
                    "$identificador [item $std->item] Valor da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMSST',
                    $std->pICMSST,
                    true,
                    "$identificador [item $std->item] Alíquota do imposto do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSST',
                    $std->vICMSST,
                    true,
                    "$identificador [item $std->item] Valor do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCPST',
                    $std->vBCFCPST,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCPST',
                    $std->pFCPST,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP) ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCPST',
                    $std->vFCPST,
                    false,
                    "$identificador [item $std->item] Valor do FCP ST"
                );

                if ($std->vICMSSTDeson != '' && $std->motDesICMSST) {

                    $this->dom->addChild(
                        $icms,
                        'vICMSSTDeson',
                        $std->vICMSSTDeson,
                        true,
                        "$identificador [item $std->item] Valor do ICMS ST desonerado"
                    );

                    $this->dom->addChild(
                        $icms,
                        'motDesICMSST',
                        $std->motDesICMSST,
                        true,
                        "$identificador [item $std->item] Motivo da desoneração do ICMS ST"
                    );
                }

                break;
            case '15':
                $this->stdTot->qBCMono += (float) !empty($std->qBCMono) ? $std->qBCMono : 0;
                $this->stdTot->vICMSMono += (float) !empty($std->vICMSMono) ? $std->vICMSMono : 0;
                $this->stdTot->qBCMonoReten += (float) !empty($std->qBCMonoReten) ? $std->qBCMonoReten : 0;
                $this->stdTot->vICMSMonoReten += (float) !empty($std->vICMSMonoReten) ? $std->vICMSMonoReten : 0;

                $icms = $this->dom->createElement("ICMS15");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 15"
                );
                $this->dom->addChild(
                    $icms,
                    'qBCMono',
                    $this->conditionalNumberFormatting($std->qBCMono, 4),
                    false,
                    "$identificador [item $std->item] Quantidade tributada"
                );
                $this->dom->addChild(
                    $icms,
                    'adRemICMS',
                    $this->conditionalNumberFormatting($std->adRemICMS, 4),
                    true,
                    "$identificador [item $std->item] Alíquota ad rem do imposto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSMono',
                    $this->conditionalNumberFormatting($std->vICMSMono),
                    true,
                    "$identificador [item $std->item] Valor do ICMS próprio"
                );
                $this->dom->addChild(
                    $icms,
                    'qBCMonoReten',
                    $this->conditionalNumberFormatting($std->qBCMonoReten, 4),
                    false,
                    "$identificador [item $std->item] Quantidade tributada sujeita a retenção"
                );
                $this->dom->addChild(
                    $icms,
                    'adRemICMSReten',
                    $this->conditionalNumberFormatting($std->adRemICMSReten, 4),
                    true,
                    "$identificador [item $std->item] Alíquota ad rem do imposto com retenção"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSMonoReten',
                    $this->conditionalNumberFormatting($std->vICMSMonoReten),
                    true,
                    "$identificador [item $std->item] Valor do ICMS com retenção"
                );
                if (!empty($std->pRedAdRem)) {
                    $this->dom->addChild(
                        $icms,
                        "pRedAdRem",
                        $this->conditionalNumberFormatting($std->pRedAdRem),
                        true,
                        "Percentual de redução do valor da alíquota adrem do ICMS"
                    );
                    $this->dom->addChild(
                        $icms,
                        "motRedAdRem",
                        $std->motRedAdRem,
                        true,
                        "Motivo da redução do adrem"
                    );
                }
                break;
            case '20':

                try {

                    $this->stdTot->vBC += (float) !empty($std->vBC) ? $std->vBC : 0;
                    $this->stdTot->vICMS += (float) !empty($std->vICMS) ? $std->vICMS : 0;
                } catch (\Exception $e) {
                }

                $icms = $this->dom->createElement("ICMS20");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 20"
                );
                $this->dom->addChild(
                    $icms,
                    'modBC',
                    $std->modBC,
                    true,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBC',
                    $std->pRedBC,
                    true,
                    "$identificador [item $std->item] Percentual da Redução de BC"
                );
                $this->dom->addChild(
                    $icms,
                    'vBC',
                    $std->vBC,
                    true,
                    "$identificador [item $std->item] Valor da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMS',
                    $std->pICMS,
                    true,
                    "$identificador [item $std->item] Alíquota do imposto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMS',
                    $std->vICMS,
                    true,
                    "$identificador [item $std->item] Valor do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCP',
                    $std->vBCFCP,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCP',
                    $std->pFCP,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP)"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCP',
                    $std->vFCP,
                    false,
                    "$identificador [item $std->item] Valor do FCP"
                );

                if ($std->vICMSDeson != '' &&  $std->motDesICMS) {

                    $this->dom->addChild(
                        $icms,
                        'vICMSDeson',
                        $std->vICMSDeson,
                        true,
                        "$identificador [item $std->item] Valor do ICMS desonerado"
                    );

                    $this->dom->addChild(
                        $icms,
                        'motDesICMS',
                        $std->motDesICMS,
                        true,
                        "$identificador [item $std->item] Motivo da desoneração do ICMS"
                    );
                }

                $this->dom->addChild(
                    $icms,
                    'indDeduzDeson',
                    $std->indDeduzDeson,
                    false,
                    "$identificador [item $std->item] Indica se o valor do ICMS desonerado (vICMSDeson) deduz do valor do item (vProd)."
                );

                break;
            case '30':

                try {

                    $this->stdTot->vBCST += (float) !empty($std->vBCST) ? $std->vBCST : 0;
                    $this->stdTot->vST += (float) !empty($std->vICMSST) ? $std->vICMSST : 0;
                } catch (\Exception $e) {
                }

                $icms = $this->dom->createElement("ICMS30");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 30"
                );
                $this->dom->addChild(
                    $icms,
                    'modBCST',
                    $std->modBCST,
                    true,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pMVAST',
                    $std->pMVAST,
                    false,
                    "$identificador [item $std->item] Percentual da margem de valor Adicionado do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBCST',
                    $std->pRedBCST,
                    false,
                    "$identificador [item $std->item] Percentual da Redução de BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCST',
                    $std->vBCST,
                    true,
                    "$identificador [item $std->item] Valor da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMSST',
                    $std->pICMSST,
                    true,
                    "$identificador [item $std->item] Alíquota do imposto do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSST',
                    $std->vICMSST,
                    true,
                    "$identificador [item $std->item] Valor do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCPST',
                    $std->vBCFCPST,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCPST',
                    $std->pFCPST,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP) ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCPST',
                    $std->vFCPST,
                    false,
                    "$identificador [item $std->item] Valor do FCP ST"
                );

                if ($std->vICMSDeson != '' &&  $std->motDesICMS) {

                    $this->dom->addChild(
                        $icms,
                        'vICMSDeson',
                        $std->vICMSDeson,
                        true,
                        "$identificador [item $std->item] Valor do ICMS desonerado"
                    );

                    $this->dom->addChild(
                        $icms,
                        'motDesICMS',
                        $std->motDesICMS,
                        true,
                        "$identificador [item $std->item] Motivo da desoneração do ICMS"
                    );
                }

                $this->dom->addChild(
                    $icms,
                    'indDeduzDeson',
                    $std->indDeduzDeson,
                    false,
                    "$identificador [item $std->item] Indica se o valor do ICMS desonerado (vICMSDeson) deduz do valor do item (vProd)."
                );
                break;
            case '40':
            case '41':
            case '50':
                $icms = $this->dom->createElement("ICMS40");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS $std->CST"
                );

                if ($std->vICMSDeson != '' &&  $std->motDesICMS) {

                    $this->dom->addChild(
                        $icms,
                        'vICMSDeson',
                        $std->vICMSDeson,
                        true,
                        "$identificador [item $std->item] Valor do ICMS desonerado"
                    );

                    $this->dom->addChild(
                        $icms,
                        'motDesICMS',
                        $std->motDesICMS,
                        true,
                        "$identificador [item $std->item] Motivo da desoneração do ICMS"
                    );
                }

                $this->dom->addChild(
                    $icms,
                    'indDeduzDeson',
                    $std->indDeduzDeson,
                    false,
                    "$identificador [item $std->item] Indica se o valor do ICMS desonerado (vICMSDeson) deduz do valor do item (vProd)."
                );
                break;
            case '51':

                try {

                    $this->stdTot->vBC += (float) !empty($std->vBC) ? $std->vBC : 0;
                    $this->stdTot->vICMS += (float) !empty($std->vICMS) ? $std->vICMS : 0;
                } catch (\Exception $e) {
                }

                $icms = $this->dom->createElement("ICMS51");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 51"
                );
                $this->dom->addChild(
                    $icms,
                    'modBC',
                    $std->modBC,
                    false,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBC',
                    $std->pRedBC,
                    false,
                    "$identificador [item $std->item] Percentual da Redução de BC"
                );

                $this->dom->addChild(
                    $icms,
                    'cBenefRBC',
                    $std->cBenefRBC,
                    false,
                    "$identificador [item $std->item]Código de Benefício Fiscal na UF aplicado ao item quando houver RBC."
                );

                $this->dom->addChild(
                    $icms,
                    'vBC',
                    $std->vBC,
                    false,
                    "$identificador [item $std->item] Valor da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMS',
                    $std->pICMS,
                    false,
                    "$identificador [item $std->item] Alíquota do imposto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSOp',
                    $std->vICMSOp,
                    false,
                    "$identificador [item $std->item] Valor do ICMS da Operação"
                );
                $this->dom->addChild(
                    $icms,
                    'pDif',
                    $std->pDif,
                    false,
                    "$identificador [item $std->item] Percentual do diferimento"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSDif',
                    $std->vICMSDif,
                    false,
                    "$identificador [item $std->item] Valor do ICMS diferido"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMS',
                    $std->vICMS,
                    false,
                    "$identificador [item $std->item] Valor do ICMS realmente devido"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCP',
                    $std->vBCFCP,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCP',
                    $std->pFCP,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP)"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCP',
                    $std->vFCP,
                    false,
                    "$identificador [item $std->item] Valor do FCP"
                );

                $this->dom->addChild(
                    $icms,
                    'pFCPDif',
                    $std->pFCPDif,
                    false,
                    "$identificador [item $std->item] Percentual do diferimento do FCP"
                );

                $this->dom->addChild(
                    $icms,
                    'vFCPDif',
                    $std->vFCPDif,
                    false,
                    "$identificador [item $std->item] Valor do FCP diferido"
                );

                $this->dom->addChild(
                    $icms,
                    'vFCPEfet',
                    $std->vFCPEfet,
                    false,
                    "$identificador [item $std->item] Valor efetivo do ICMS relativo ao Fundo de Combate à Pobreza (FCP)."
                );

                break;
            case '53':
                $this->stdTot->qBCMono += (float) !empty($std->qBCMono) ? $std->qBCMono : 0;
                $this->stdTot->vICMSMono += (float) !empty($std->vICMSMono) ? $std->vICMSMono : 0;
                $this->stdTot->qBCMonoReten += (float) !empty($std->qBCMonoReten) ? $std->qBCMonoReten : 0;
                $this->stdTot->vICMSMonoReten += (float) !empty($std->vICMSMonoReten) ? $std->vICMSMonoReten : 0;

                $icms = $this->dom->createElement("ICMS53");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 53"
                );
                $this->dom->addChild(
                    $icms,
                    'qBCMono',
                    $this->conditionalNumberFormatting($std->qBCMono, 4),
                    false,
                    "$identificador [item $std->item] BC do ICMS em quantidade conforme unidade de medida "
                        . "estabelecida na legislação para o produto"
                );
                $this->dom->addChild(
                    $icms,
                    'adRemICMS',
                    $this->conditionalNumberFormatting($std->adRemICMS, 4),
                    false,
                    "$identificador [item $std->item] Alíquota ad rem do ICMS estabelecida para o produto."
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSMonoOp',
                    $this->conditionalNumberFormatting($std->vICMSMonoOp),
                    false,
                    "$identificador [item $std->item] valor do ICMS é obtido pela multiplicação da alíquota ad "
                        . "rem pela quantidade do produto conforme unidade de "
                        . "medida estabelecida em legislação, como se não houvesseo diferimento."
                );
                $this->dom->addChild(
                    $icms,
                    'pDif',
                    $this->conditionalNumberFormatting($std->pDif, 4),
                    false,
                    "$identificador [item $std->item] Percentual do diferimento"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSMonoDif',
                    $this->conditionalNumberFormatting($std->vICMSMonoDif),
                    false,
                    "$identificador [item $std->item] Valor do ICMS diferido"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSMono',
                    $this->conditionalNumberFormatting($std->vICMSMono),
                    false,
                    "$identificador [item $std->item] Valor do ICMS próprio devido"
                );

                $this->dom->addChild(
                    $icms,
                    'qBCMonoDif',
                    $std->qBCMonoDif,
                    false,
                    "$identificador [item $std->item] Quantidade tributada diferida"
                );

                $this->dom->addChild(
                    $icms,
                    'adRemICMSDif',
                    $std->adRemICMSDif,
                    false,
                    "$identificador [item $std->item] Alíquota ad rem do imposto diferido"
                );

                break;
            case '60':
                $icms = $this->dom->createElement("ICMS60");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 60"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCSTRet',
                    $std->vBCSTRet,
                    false,
                    "$identificador [item $std->item] Valor da BC do ICMS ST retido"
                );
                $this->dom->addChild(
                    $icms,
                    'pST',
                    $std->pST,
                    false,
                    "$identificador [item $std->item] Valor do ICMS ST retido"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSSubstituto',
                    $std->vICMSSubstituto,
                    false,
                    "$identificador [item $std->item] Valor do ICMS próprio do Substituto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSSTRet',
                    $std->vICMSSTRet,
                    false,
                    "$identificador [item $std->item] Valor do ICMS ST retido"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCPSTRet',
                    $std->vBCFCPSTRet,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo "
                        . "do FCP retido anteriormente por ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCPSTRet',
                    $std->pFCPSTRet,
                    false,
                    "$identificador [item $std->item] Percentual do FCP retido "
                        . "anteriormente por Substituição Tributária"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCPSTRet',
                    $std->vFCPSTRet,
                    false,
                    "$identificador [item $std->item] Valor do FCP retido por "
                        . "Substituição Tributária"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBCEfet',
                    $std->pRedBCEfet,
                    false,
                    "$identificador [item $std->item] Percentual de redução "
                        . "para obtenção da base de cálculo efetiva (vBCEfet)"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCEfet',
                    $std->vBCEfet,
                    false,
                    "$identificador [item $std->item] base de calculo efetiva"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMSEfet',
                    $std->pICMSEfet,
                    false,
                    "$identificador [item $std->item] Alíquota do ICMS na operação a consumidor final"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSEfet',
                    $std->vICMSEfet,
                    false,
                    "$identificador [item $std->item] Valor do ICMS efetivo"
                );
                break;
            case '61':
                $this->stdTot->qBCMonoRet += (float) !empty($std->qBCMonoRet) ? $std->qBCMonoRet : 0;
                $this->stdTot->vICMSMonoRet += (float) !empty($std->vICMSMonoRet) ? $std->vICMSMonoRet : 0;

                $icms = $this->dom->createElement("ICMS61");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 61"
                );
                $this->dom->addChild(
                    $icms,
                    'qBCMonoRet',
                    $this->conditionalNumberFormatting($std->qBCMonoRet, 4),
                    false,
                    "$identificador [item $std->item] Quantidade tributada retida anteriormente"
                );
                $this->dom->addChild(
                    $icms,
                    'adRemICMSRet',
                    $this->conditionalNumberFormatting($std->adRemICMSRet, 4),
                    true,
                    "$identificador [item $std->item] Alíquota ad rem do imposto retido anteriormente"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSMonoRet',
                    $this->conditionalNumberFormatting($std->vICMSMonoRet),
                    true,
                    "$identificador [item $std->item] Valor do ICMS retido anteriormente"
                );
                break;
            case '70':

                try {

                    $this->stdTot->vBC += (float) !empty($std->vBC) ? $std->vBC : 0;
                    $this->stdTot->vICMS += (float) !empty($std->vICMS) ? $std->vICMS : 0;
                    $this->stdTot->vBCST += (float) !empty($std->vBCST) ? $std->vBCST : 0;
                    $this->stdTot->vST += (float) !empty($std->vICMSST) ? $std->vICMSST : 0;
                } catch (\Exception $e) {
                }

                $icms = $this->dom->createElement("ICMS70");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 70"
                );
                $this->dom->addChild(
                    $icms,
                    'modBC',
                    $std->modBC,
                    true,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBC',
                    $std->pRedBC,
                    true,
                    "$identificador [item $std->item] Percentual da Redução de BC"
                );
                $this->dom->addChild(
                    $icms,
                    'vBC',
                    $std->vBC,
                    true,
                    "$identificador [item $std->item] Valor da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMS',
                    $std->pICMS,
                    true,
                    "$identificador [item $std->item] Alíquota do imposto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMS',
                    $std->vICMS,
                    true,
                    "$identificador [item $std->item] Valor do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCP',
                    $std->vBCFCP,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCP',
                    $std->pFCP,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP)"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCP',
                    $std->vFCP,
                    false,
                    "$identificador [item $std->item] Valor do FCP"
                );
                $this->dom->addChild(
                    $icms,
                    'modBCST',
                    $std->modBCST,
                    true,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pMVAST',
                    $std->pMVAST,
                    false,
                    "$identificador [item $std->item] Percentual da margem de valor Adicionado do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBCST',
                    $std->pRedBCST,
                    false,
                    "$identificador [item $std->item] Percentual da Redução de BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCST',
                    $std->vBCST,
                    true,
                    "$identificador [item $std->item] Valor da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMSST',
                    $std->pICMSST,
                    true,
                    "$identificador [item $std->item] Alíquota do imposto do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSST',
                    $std->vICMSST,
                    true,
                    "$identificador [item $std->item] Valor do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCPST',
                    $std->vBCFCPST,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCPST',
                    $std->pFCPST,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP) ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCPST',
                    $std->vFCPST,
                    false,
                    "$identificador [item $std->item] Valor do FCP ST"
                );

                if ($std->vICMSDeson != '' &&  $std->motDesICMS) {

                    $this->dom->addChild(
                        $icms,
                        'vICMSDeson',
                        $std->vICMSDeson,
                        true,
                        "$identificador [item $std->item] Valor do ICMS desonerado"
                    );

                    $this->dom->addChild(
                        $icms,
                        'motDesICMS',
                        $std->motDesICMS,
                        true,
                        "$identificador [item $std->item] Motivo da desoneração do ICMS"
                    );
                }

                $this->dom->addChild(
                    $icms,
                    'indDeduzDeson',
                    $std->indDeduzDeson,
                    false,
                    "$identificador [item $std->item] Indica se o valor do ICMS desonerado (vICMSDeson) deduz do valor do item (vProd)."
                );

                $this->dom->addChild(
                    $icms,
                    'vICMSSTDeson',
                    $std->vICMSSTDeson,
                    false,
                    "$identificador [item $std->item] Valor do ICMS ST desonerado"
                );

                $this->dom->addChild(
                    $icms,
                    'motDesICMSST',
                    $std->motDesICMSST,
                    false,
                    "$identificador [item $std->item] Motivo da desoneração do ICMS ST"
                );

                break;
            case '90':

                try {

                    $this->stdTot->vBC += (float) !empty($std->vBC) ? $std->vBC : 0;
                    $this->stdTot->vICMS += (float) !empty($std->vICMS) ? $std->vICMS : 0;
                    $this->stdTot->vBCST += (float) !empty($std->vBCST) ? $std->vBCST : 0;
                    $this->stdTot->vST += (float) !empty($std->vICMSST) ? $std->vICMSST : 0;
                } catch (\Exception $e) {
                }

                $icms = $this->dom->createElement("ICMS90");
                $this->dom->addChild(
                    $icms,
                    'orig',
                    $std->orig,
                    true,
                    "$identificador [item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icms,
                    'CST',
                    $std->CST,
                    true,
                    "$identificador [item $std->item] Tributação do ICMS = 90"
                );
                $this->dom->addChild(
                    $icms,
                    'modBC',
                    $std->modBC,
                    false,
                    "$identificador [item $std->item] Modalidade de determinação da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'vBC',
                    $std->vBC,
                    false,
                    "$identificador [item $std->item] Valor da BC do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBC',
                    $std->pRedBC,
                    false,
                    "$identificador [item $std->item] Percentual da Redução de BC"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMS',
                    $std->pICMS,
                    false,
                    "$identificador [item $std->item] Alíquota do imposto"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMS',
                    $std->vICMS,
                    false,
                    "$identificador [item $std->item] Valor do ICMS"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCP',
                    $std->vBCFCP,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCP',
                    $std->pFCP,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP)"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCP',
                    $std->vFCP,
                    false,
                    "$identificador [item $std->item] Valor do FCP"
                );

                if ($std->modBCST != '') {

                    $this->dom->addChild(
                        $icms,
                        'modBCST',
                        $std->modBCST,
                        true,
                        "$identificador [item $std->item] Modalidade de determinação da BC do ICMS ST"
                    );
                }

                $this->dom->addChild(
                    $icms,
                    'pMVAST',
                    $std->pMVAST,
                    false,
                    "$identificador [item $std->item] Percentual da margem de valor Adicionado do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pRedBCST',
                    $std->pRedBCST,
                    false,
                    "$identificador [item $std->item] Percentual da Redução de BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCST',
                    $std->vBCST,
                    false,
                    "$identificador [item $std->item] Valor da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pICMSST',
                    $std->pICMSST,
                    false,
                    "$identificador [item $std->item] Alíquota do imposto do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vICMSST',
                    $std->vICMSST,
                    false,
                    "$identificador [item $std->item] Valor do ICMS ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vBCFCPST',
                    $std->vBCFCPST,
                    false,
                    "$identificador [item $std->item] Valor da Base de Cálculo do FCP ST"
                );
                $this->dom->addChild(
                    $icms,
                    'pFCPST',
                    $std->pFCPST,
                    false,
                    "$identificador [item $std->item] Percentual do Fundo de "
                        . "Combate à Pobreza (FCP) ST"
                );
                $this->dom->addChild(
                    $icms,
                    'vFCPST',
                    $std->vFCPST,
                    false,
                    "$identificador [item $std->item] Valor do FCP ST"
                );

                if ($std->vICMSDeson != '' &&  $std->motDesICMS) {

                    $this->dom->addChild(
                        $icms,
                        'vICMSDeson',
                        $std->vICMSDeson,
                        true,
                        "$identificador [item $std->item] Valor do ICMS desonerado"
                    );

                    $this->dom->addChild(
                        $icms,
                        'motDesICMS',
                        $std->motDesICMS,
                        true,
                        "$identificador [item $std->item] Motivo da desoneração do ICMS"
                    );
                }

                $this->dom->addChild(
                    $icms,
                    'indDeduzDeson',
                    $std->indDeduzDeson,
                    false,
                    "$identificador [item $std->item] Indica se o valor do ICMS desonerado (vICMSDeson) deduz do valor do item (vProd)."
                );

                if ($std->vICMSSTDeson != '' && $std->motDesICMSST) {

                    $this->dom->addChild(
                        $icms,
                        'vICMSSTDeson',
                        $std->vICMSSTDeson,
                        true,
                        "$identificador [item $std->item] Valor do ICMS ST desonerado"
                    );

                    $this->dom->addChild(
                        $icms,
                        'motDesICMSST',
                        $std->motDesICMSST,
                        true,
                        "$identificador [item $std->item] Motivo da desoneração do ICMS ST"
                    );
                }

                break;
        }
        $tagIcms = $this->dom->createElement('ICMS');
        if (isset($icms)) {
            $tagIcms->appendChild($icms);
        }
        $this->aICMS[$std->item] = $tagIcms;
        return $tagIcms;
    }
    /**
     * Grupo de Partilha do ICMS entre a UF de origem e UF de destino ou
     * a UF definida na legislação. N10a pai N01
     * tag NFe/infNFe/det[]/imposto/ICMS/ICMSPart
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagICMSPart(stdClass $std)
    {
        $possible = [
            'item',
            'orig',
            'CST',
            'modBC',
            'vBC',
            'pRedBC',
            'pICMS',
            'vICMS',
            'modBCST',
            'pMVAST',
            'pRedBCST',
            'vBCST',
            'pICMSST',
            'vICMSST',
            'pBCOp',
            'UFST',
            'vBCFCPST',
            'pFCPST',
            'vFCPST',
            'vBCFCPST',
            'pFCPST',
            'vFCPST'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $icmsPart = $this->dom->createElement("ICMSPart");
        $this->dom->addChild(
            $icmsPart,
            'orig',
            $std->orig,
            true,
            "[item $std->item] Origem da mercadoria"
        );
        $this->dom->addChild(
            $icmsPart,
            'CST',
            $std->CST,
            true,
            "[item $std->item] Tributação do ICMS 10 ou 90"
        );
        $this->dom->addChild(
            $icmsPart,
            'modBC',
            $std->modBC,
            true,
            "[item $std->item] Modalidade de determinação da BC do ICMS"
        );
        $this->dom->addChild(
            $icmsPart,
            'vBC',
            $std->vBC,
            true,
            "[item $std->item] Valor da BC do ICMS"
        );
        $this->dom->addChild(
            $icmsPart,
            'pRedBC',
            $std->pRedBC,
            false,
            "[item $std->item] Percentual da Redução de BC"
        );
        $this->dom->addChild(
            $icmsPart,
            'pICMS',
            $std->pICMS,
            true,
            "[item $std->item] Alíquota do imposto"
        );
        $this->dom->addChild(
            $icmsPart,
            'vICMS',
            $std->vICMS,
            true,
            "[item $std->item] Valor do ICMS"
        );
        $this->dom->addChild(
            $icmsPart,
            'modBCST',
            $std->modBCST,
            true,
            "[item $std->item] Modalidade de determinação da BC do ICMS ST"
        );
        $this->dom->addChild(
            $icmsPart,
            'pMVAST',
            $std->pMVAST,
            false,
            "[item $std->item] Percentual da margem de valor Adicionado do ICMS ST"
        );
        $this->dom->addChild(
            $icmsPart,
            'pRedBCST',
            $std->pRedBCST,
            false,
            "[item $std->item] Percentual da Redução de BC do ICMS ST"
        );
        $this->dom->addChild(
            $icmsPart,
            'vBCST',
            $std->vBCST,
            true,
            "[item $std->item] Valor da BC do ICMS ST"
        );
        $this->dom->addChild(
            $icmsPart,
            'pICMSST',
            $std->pICMSST,
            true,
            "[item $std->item] Alíquota do imposto do ICMS ST"
        );
        $this->dom->addChild(
            $icmsPart,
            'vICMSST',
            $std->vICMSST,
            true,
            "[item $std->item] Valor do ICMS ST"
        );

        if ($std->vBCFCPST && $std->pFCPST && $std->vFCPST) {
            $this->dom->addChild(
                $icmsPart,
                'vBCFCPST',
                $std->vBCFCPST,
                true,
                "[item $std->item] Valor da Base de cálculo do FCP retido por substituicao tributaria."
            );
            $this->dom->addChild(
                $icmsPart,
                'pFCPST',
                $std->pFCPST,
                true,
                "[item $std->item] Percentual de FCP retido por substituição tributária."
            );
            $this->dom->addChild(
                $icmsPart,
                'vFCPST',
                $std->vFCPST,
                true,
                "[item $std->item] Valor do FCP retido por substituição tributária."
            );
        }

        $this->dom->addChild(
            $icmsPart,
            'pBCOp',
            $std->pBCOp,
            true,
            "[item $std->item] Percentual da BC operação própria"
        );
        $this->dom->addChild(
            $icmsPart,
            'UFST',
            $std->UFST,
            true,
            "[item $std->item] UF para qual é devido o ICMS ST"
        );
        //caso exista a tag aICMS[$std->item] inserir nela caso contrario criar
        if (!empty($this->aICMS[$std->item])) {
            $tagIcms = $this->aICMS[$std->item];
        } else {
            $tagIcms = $this->dom->createElement('ICMS');
        }
        $this->dom->appChild($tagIcms, $icmsPart, "Inserindo ICMSPart em ICMS[$std->item]");
        $this->aICMS[$std->item] = $tagIcms;
        return $tagIcms;
    }

    /**
     * Grupo de Repasse de ICMSST retido anteriormente em operações
     * interestaduais com repasses através do Substituto Tributário
     * tag NFe/infNFe/det[]/imposto/ICMS/ICMSST N10b pai N01
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagICMSST(stdClass $std)
    {
        $possible = [
            'item',
            'orig',
            'CST',
            'vBCSTRet',
            'vICMSSTRet',
            'vBCSTDest',
            'vICMSSTDest',
            'vBCFCPSTRet',
            'pFCPSTRet',
            'vFCPSTRet',
            'pST',
            'vICMSSubstituto',
            'pRedBCEfet',
            'vBCEfet',
            'pICMSEfet',
            'vICMSEfet'
        ];

        $std = $this->equilizeParameters($std, $possible);
        $icmsST = $this->dom->createElement("ICMSST");
        $this->dom->addChild(
            $icmsST,
            'orig',
            $std->orig,
            true,
            "[item $std->item] Origem da mercadoria"
        );
        $this->dom->addChild(
            $icmsST,
            'CST',
            $std->CST,
            true,
            "[item $std->item] Tributação do ICMS 41 ou 60"
        );
        $this->dom->addChild(
            $icmsST,
            'vBCSTRet',
            $std->vBCSTRet,
            true,
            "[item $std->item] Valor do BC do ICMS ST retido na UF remetente"
        );
        $this->dom->addChild(
            $icmsST,
            'pST',
            $std->pST,
            false,
            "[item $std->item] Alíquota suportada pelo Consumidor Final"
        );
        $this->dom->addChild(
            $icmsST,
            'vICMSSubstituto',
            $std->vICMSSubstituto,
            false,
            "[item $std->item] Valor do ICMS próprio do Substituto"
        );
        $this->dom->addChild(
            $icmsST,
            'vICMSSTRet',
            $std->vICMSSTRet,
            true,
            "[item $std->item] Valor do ICMS ST retido na UF remetente"
        );
        $this->dom->addChild(
            $icmsST,
            'vBCFCPSTRet',
            $std->vBCFCPSTRet,
            false,
            "[item $std->item] Valor da Base de Cálculo do FCP"
        );
        $this->dom->addChild(
            $icmsST,
            'pFCPSTRet',
            $std->pFCPSTRet,
            false,
            "[item $std->item] Percentual do FCP retido"
        );
        $this->dom->addChild(
            $icmsST,
            'vFCPSTRet',
            $std->vFCPSTRet,
            false,
            "[item $std->item] Valor do FCP retido"
        );
        $this->dom->addChild(
            $icmsST,
            'vBCSTDest',
            $std->vBCSTDest,
            true,
            "[item $std->item] Valor da BC do ICMS ST da UF destino"
        );
        $this->dom->addChild(
            $icmsST,
            'vICMSSTDest',
            $std->vICMSSTDest,
            true,
            "[item $std->item] Valor do ICMS ST da UF destino"
        );
        $this->dom->addChild(
            $icmsST,
            'pRedBCEfet',
            $std->pRedBCEfet,
            false,
            "[item $std->item] Percentual de redução da base de cálculo efetiva"
        );
        $this->dom->addChild(
            $icmsST,
            'vBCEfet',
            $std->vBCEfet,
            false,
            "[item $std->item] Valor da base de cálculo efetiva"
        );
        $this->dom->addChild(
            $icmsST,
            'pICMSEfet',
            $std->pICMSEfet,
            false,
            "[item $std->item] Alíquota do ICMS efetiva"
        );
        $this->dom->addChild(
            $icmsST,
            'vICMSEfet',
            $std->vICMSEfet,
            false,
            "[item $std->item] Valor do ICMS efetivo"
        );
        //caso exista a tag aICMS[$std->item] inserir nela caso contrario criar
        if (!empty($this->aICMS[$std->item])) {
            $tagIcms = $this->aICMS[$std->item];
        } else {
            $tagIcms = $this->dom->createElement('ICMS');
        }
        $this->dom->appChild($tagIcms, $icmsST, "Inserindo ICMSST em ICMS[$std->item]");
        $this->aICMS[$std->item] = $tagIcms;
        return $tagIcms;
    }

    /**
     * Grupo ICMS Previsto no Pagamento Antecipado NB01 pai N01
     * tag NFe/infNFe/det[]/imposto/ICMS/ICMSPrevistoPagtoAntecip NB01 pai N01
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagICMSPrevistoPagtoAntecip(stdClass $std)
    {
        $possible = [
            'item',
            'vICMSPrevisto'
        ];
        $std = $this->equilizeParameters($std, $possible);
        $icmsPrev = $this->dom->createElement("ICMSPrevistoPagtoAntecip");
        $this->dom->addChild(
            $icmsPrev,
            'vICMSPrevisto',
            $this->transformMoney($std->vICMSPrevisto, 2, '.', ''),
            true,
            "[item $std->item] Valor do ICMS Previsto"
        );
        if (!empty($this->aICMS[$std->item])) {
            $tagIcms = $this->aICMS[$std->item];
        } else {
            $tagIcms = $this->dom->createElement('ICMS');
        }
        $this->dom->appChild($tagIcms, $icmsPrev, "Inserindo ICMSPrevistoPagtoAntecip em ICMS[$std->item]");
        $this->aICMS[$std->item] = $tagIcms;
        return $tagIcms;
    }

    /**
     * Tributação ICMS pelo Simples Nacional N10c pai N01
     * tag NFe/infNFe/det[]/imposto/ICMS/ICMSSN N10c pai N01
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagICMSSN(stdClass $std)
    {
        $possible = [
            'item',
            'orig',
            'CSOSN',
            'pCredSN',
            'vCredICMSSN',
            'modBCST',
            'pMVAST',
            'pRedBCST',
            'vBCST',
            'pICMSST',
            'vICMSST',
            'vBCFCPST',
            'pFCPST',
            'vFCPST',
            'vBCSTRet',
            'pST',
            'vICMSSTRet',
            'vBCFCPSTRet',
            'pFCPSTRet',
            'vFCPSTRet',
            'modBC',
            'vBC',
            'pRedBC',
            'pICMS',
            'vICMS',
            'pRedBCEfet',
            'vBCEfet',
            'pICMSEfet',
            'vICMSEfet',
            'vICMSSubstituto'
        ];
        $std = $this->equilizeParameters($std, $possible);

        //totalizador

        try {
            $this->stdTot->vBC += (float) $std->vBC;
            $this->stdTot->vICMS += (float) $std->vICMS;
            $this->stdTot->vBCST += (float) $std->vBCST;
            $this->stdTot->vST += (float) $std->vICMSST;
            $this->stdTot->vFCPST += (float) !empty($std->vFCPST) ? $std->vFCPST : 0;
            $this->stdTot->vFCPSTRet += (float) !empty($std->vFCPST) ? $std->vFCPSTRet : 0;
        } catch (\Exception $e) {
        }

        switch ($std->CSOSN) {
            case '101':
                $icmsSN = $this->dom->createElement("ICMSSN101");
                $this->dom->addChild(
                    $icmsSN,
                    'orig',
                    $std->orig,
                    true,
                    "[item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'CSOSN',
                    $std->CSOSN,
                    true,
                    "[item $std->item] Código de Situação da Operação Simples Nacional"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pCredSN',
                    $std->pCredSN,
                    true,
                    "[item $std->item] Alíquota aplicável de cálculo do crédito (Simples Nacional)."
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vCredICMSSN',
                    $std->vCredICMSSN,
                    true,
                    "[item $std->item] Valor crédito do ICMS que pode ser aproveitado nos termos do"
                        . " art. 23 da LC 123 (Simples Nacional)"
                );
                break;
            case '102':
            case '103':
            case '300':
            case '400':
                $icmsSN = $this->dom->createElement("ICMSSN102");
                $this->dom->addChild(
                    $icmsSN,
                    'orig',
                    $std->orig,
                    true,
                    "[item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'CSOSN',
                    $std->CSOSN,
                    true,
                    "[item $std->item] Código de Situação da Operação Simples Nacional"
                );
                break;
            case '201':
                $icmsSN = $this->dom->createElement("ICMSSN201");
                $this->dom->addChild(
                    $icmsSN,
                    'orig',
                    $std->orig,
                    true,
                    "[item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'CSOSN',
                    $std->CSOSN,
                    true,
                    "[item $std->item] Código de Situação da Operação Simples Nacional"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'modBCST',
                    $std->modBCST,
                    true,
                    "[item $std->item] Alíquota aplicável de cálculo do crédito (Simples Nacional)."
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pMVAST',
                    $std->pMVAST,
                    false,
                    "[item $std->item] Percentual da margem de valor Adicionado do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pRedBCST',
                    $std->pRedBCST,
                    false,
                    "[item $std->item] Percentual da Redução de BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCST',
                    $std->vBCST,
                    true,
                    "[item $std->item] Valor da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pICMSST',
                    $std->pICMSST,
                    true,
                    "[item $std->item] Alíquota do imposto do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vICMSST',
                    $std->vICMSST,
                    true,
                    "[item $std->item] Valor do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCFCPST',
                    $std->vBCFCPST,
                    isset($std->vBCFCPST) ? true : false,
                    "[item $std->item] Valor da Base de Cálculo do FCP "
                        . "retido por Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pFCPST',
                    $std->pFCPST,
                    isset($std->pFCPST) ? true : false,
                    "[item $std->item] Percentual do FCP retido por "
                        . "Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vFCPST',
                    $std->vFCPST,
                    isset($std->vFCPST) ? true : false,
                    "[item $std->item] Valor do FCP retido por Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pCredSN',
                    $std->pCredSN,
                    false,
                    "[item $std->item] Alíquota aplicável de cálculo do crédito (Simples Nacional)."
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vCredICMSSN',
                    $std->vCredICMSSN,
                    false,
                    "[item $std->item] Valor crédito do ICMS que pode ser aproveitado nos "
                        . "termos do art. 23 da LC 123 (Simples Nacional)"
                );
                break;
            case '202':
            case '203':
                $icmsSN = $this->dom->createElement("ICMSSN202");
                $this->dom->addChild(
                    $icmsSN,
                    'orig',
                    $std->orig,
                    true,
                    "[item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'CSOSN',
                    $std->CSOSN,
                    true,
                    "[item $std->item] Código de Situação da Operação Simples Nacional"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'modBCST',
                    $std->modBCST,
                    true,
                    "[item $std->item] Alíquota aplicável de cálculo do crédito (Simples Nacional)."
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pMVAST',
                    $std->pMVAST,
                    false,
                    "[item $std->item] Percentual da margem de valor Adicionado do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pRedBCST',
                    $std->pRedBCST,
                    false,
                    "[item $std->item] Percentual da Redução de BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCST',
                    $std->vBCST,
                    true,
                    "[item $std->item] Valor da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pICMSST',
                    $std->pICMSST,
                    true,
                    "[item $std->item] Alíquota do imposto do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vICMSST',
                    $std->vICMSST,
                    true,
                    "[item $std->item] Valor do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCFCPST',
                    $std->vBCFCPST,
                    isset($std->vBCFCPST) ? true : false,
                    "[item $std->item] Valor da Base de Cálculo do FCP "
                        . "retido por Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pFCPST',
                    $std->pFCPST,
                    isset($std->pFCPST) ? true : false,
                    "[item $std->item] Percentual do FCP retido por "
                        . "Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vFCPST',
                    $std->vFCPST,
                    isset($std->vFCPST) ? true : false,
                    "[item $std->item] Valor do FCP retido por Substituição Tributária"
                );
                break;
            case '500':
                $icmsSN = $this->dom->createElement("ICMSSN500");
                $this->dom->addChild(
                    $icmsSN,
                    'orig',
                    $std->orig,
                    true,
                    "[item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'CSOSN',
                    $std->CSOSN,
                    true,
                    "[item $std->item] Código de Situação da Operação Simples Nacional"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCSTRet',
                    $std->vBCSTRet,
                    isset($std->vBCSTRet) ? true : false,
                    "[item $std->item] Valor da BC do ICMS ST retido"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pST',
                    $std->pST,
                    isset($std->pST) ? true : false,
                    "[item $std->item] Alíquota suportada pelo Consumidor Final"
                );

                $this->dom->addChild(
                    $icmsSN,
                    'vICMSSubstituto',
                    !empty($std->vICMSSubstituto) ? number_format($std->vICMSSubstituto, 2, '.', '') : null,
                    false,
                    "[item $std->item] Valor do ICMS próprio do Substituto"
                );

                $this->dom->addChild(
                    $icmsSN,
                    'vICMSSTRet',
                    $std->vICMSSTRet,
                    isset($std->vICMSSTRet) ? true : false,
                    "[item $std->item] Valor do ICMS ST retido"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCFCPSTRet',
                    $std->vBCFCPSTRet,
                    isset($std->vBCFCPSTRet) ? true : false,
                    "[item $std->item] Valor da Base de Cálculo do FCP "
                        . "retido anteriormente por Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pFCPSTRet',
                    $std->pFCPSTRet,
                    isset($std->pFCPSTRet) ? true : false,
                    "[item $std->item] Percentual do FCP retido anteriormente por "
                        . "Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vFCPSTRet',
                    $std->vFCPSTRet,
                    isset($std->vFCPSTRet) ? true : false,
                    "[item $std->item] Valor do FCP retido anteiormente por "
                        . "Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pRedBCEfet',
                    $std->pRedBCEfet,
                    isset($std->pRedBCEfet) ? true : false,
                    "[item $std->item] Percentual de redução da base "
                        . "de cálculo efetiva"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCEfet',
                    $std->vBCEfet,
                    isset($std->vBCEfet) ? true : false,
                    "[item $std->item] Valor da base de cálculo efetiva"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pICMSEfet',
                    $std->pICMSEfet,
                    isset($std->pICMSEfet) ? true : false,
                    "[item $std->item] Alíquota do ICMS efetiva"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vICMSEfet',
                    $std->vICMSEfet,
                    isset($std->vICMSEfet) ? true : false,
                    "[item $std->item] Valor do ICMS efetivo"
                );
                break;
            case '900':
                $icmsSN = $this->dom->createElement("ICMSSN900");
                $this->dom->addChild(
                    $icmsSN,
                    'orig',
                    $std->orig,
                    true,
                    "[item $std->item] Origem da mercadoria"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'CSOSN',
                    $std->CSOSN,
                    true,
                    "[item $std->item] Código de Situação da Operação Simples Nacional"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'modBC',
                    $std->modBC,
                    isset($std->modBC) ? true : false,
                    "[item $std->item] Modalidade de determinação da BC do ICMS"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBC',
                    $std->vBC,
                    isset($std->vBC) ? true : false,
                    "[item $std->item] Valor da BC do ICMS"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pRedBC',
                    $std->pRedBC,
                    false,
                    "[item $std->item] Percentual da Redução de BC"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pICMS',
                    $std->pICMS,
                    isset($std->pICMS) ? true : false,
                    "[item $std->item] Alíquota do imposto"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vICMS',
                    $std->vICMS,
                    isset($std->pICMS) ? true : false,
                    "[item $std->item] Valor do ICMS"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'modBCST',
                    $std->modBCST,
                    isset($std->modBCST) ? true : false,
                    "[item $std->item] Alíquota aplicável de cálculo do crédito (Simples Nacional)."
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pMVAST',
                    $std->pMVAST,
                    false,
                    "[item $std->item] Percentual da margem de valor Adicionado do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pRedBCST',
                    $std->pRedBCST,
                    false,
                    "[item $std->item] Percentual da Redução de BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCST',
                    $std->vBCST,
                    isset($std->vBCST) ? true : false,
                    "[item $std->item] Valor da BC do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pICMSST',
                    $std->pICMSST,
                    isset($std->pICMSST) ? true : false,
                    "[item $std->item] Alíquota do imposto do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vICMSST',
                    $std->vICMSST,
                    isset($std->vICMSST) ? true : false,
                    "[item $std->item] Valor do ICMS ST"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vBCFCPST',
                    $std->vBCFCPST,
                    isset($std->vBCFCPST) ? true : false,
                    "[item $std->item] Valor da Base de Cálculo do FCP "
                        . "retido por Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pFCPST',
                    $std->pFCPST,
                    isset($std->pFCPST) ? true : false,
                    "[item $std->item] Percentual do FCP retido por "
                        . "Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vFCPST',
                    $std->vFCPST,
                    isset($std->vFCPST) ? true : false,
                    "[item $std->item] Valor do FCP retido por Substituição Tributária"
                );
                $this->dom->addChild(
                    $icmsSN,
                    'pCredSN',
                    $std->pCredSN,
                    isset($std->pCredSN) ? true : false,
                    "[item $std->item] Alíquota aplicável de cálculo do crédito (Simples Nacional)."
                );
                $this->dom->addChild(
                    $icmsSN,
                    'vCredICMSSN',
                    $std->vCredICMSSN,
                    isset($std->vCredICMSSN) ? true : false,
                    "[item $std->item] Valor crédito do ICMS que pode ser aproveitado nos termos do"
                        . " art. 23 da LC 123 (Simples Nacional)"
                );
                break;
        }
        //caso exista a tag aICMS[$std-item] inserir nela caso contrario criar
        if (!empty($this->aICMS[$std->item])) {
            $tagIcms = $this->aICMS[$std->item];
        } else {
            $tagIcms = $this->dom->createElement('ICMS');
        }
        if (isset($icmsSN)) {
            $this->dom->appChild($tagIcms, $icmsSN, "Inserindo ICMSST em ICMS[$std->item]");
        }
        $this->aICMS[$std->item] = $tagIcms;
        return $tagIcms;
    }

    /**
     * Grupo ICMSUFDest NA01 pai M01
     * tag NFe/infNFe/det[]/imposto/ICMSUFDest (opcional)
     * Grupo a ser informado nas vendas interestaduais para consumidor final,
     * não contribuinte do ICMS
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagICMSUFDest(stdClass $std)
    {
        $possible = [
            'item',
            'vBCUFDest',
            'vBCFCPUFDest',
            'pFCPUFDest',
            'pICMSUFDest',
            'pICMSInter',
            'pICMSInterPart',
            'vFCPUFDest',
            'vICMSUFDest',
            'vICMSUFRemet'
        ];
        $std = $this->equilizeParameters($std, $possible);

        try {
            $this->stdTot->vICMSUFDest += (float) $std->vICMSUFDest;
            $this->stdTot->vFCPUFDest += (float) $std->vFCPUFDest;
            $this->stdTot->vICMSUFRemet += (float) $std->vICMSUFRemet;
        } catch (\Exception $e) {
        }

        $icmsUFDest = $this->dom->createElement('ICMSUFDest');
        $this->dom->addChild(
            $icmsUFDest,
            "vBCUFDest",
            $std->vBCUFDest,
            true,
            "[item $std->item] Valor da BC do ICMS na UF do destinatário"
        );
        $this->dom->addChild(
            $icmsUFDest,
            "vBCFCPUFDest",
            $std->vBCFCPUFDest,
            false,
            "[item $std->item] Valor da BC do ICMS na UF do destinatário"
        );
        $this->dom->addChild(
            $icmsUFDest,
            "pFCPUFDest",
            $std->pFCPUFDest,
            false,
            "[item $std->item] Percentual do ICMS relativo ao Fundo de Combate à Pobreza (FCP) na UF de destino"
        );
        $this->dom->addChild(
            $icmsUFDest,
            "pICMSUFDest",
            $std->pICMSUFDest,
            true,
            "[item $std->item] Alíquota interna da UF do destinatário"
        );
        $this->dom->addChild(
            $icmsUFDest,
            "pICMSInter",
            $std->pICMSInter,
            true,
            "[item $std->item] Alíquota interestadual das UF envolvidas"
        );
        $this->dom->addChild(
            $icmsUFDest,
            "pICMSInterPart",
            $std->pICMSInterPart,
            true,
            "[item $std->item] Percentual provisório de partilha entre os Estados"
        );
        $this->dom->addChild(
            $icmsUFDest,
            "vFCPUFDest",
            $std->vFCPUFDest,
            false,
            "[item $std->item] Valor do ICMS relativo ao Fundo de Combate à Pobreza (FCP) da UF de destino"
        );
        $this->dom->addChild(
            $icmsUFDest,
            "vICMSUFDest",
            $std->vICMSUFDest,
            true,
            "[item $std->item] Valor do ICMS de partilha para a UF do destinatário"
        );
        $this->dom->addChild(
            $icmsUFDest,
            "vICMSUFRemet",
            $std->vICMSUFRemet,
            true,
            "[item $std->item] Valor do ICMS de partilha para a UF do remetente"
        );
        $this->aICMSUFDest[$std->item] = $icmsUFDest;
        return $icmsUFDest;
    }

    /**
     * Grupo IPI O01 pai M01
     * tag NFe/infNFe/det[]/imposto/IPI (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagIPI(stdClass $std)
    {
        $possible = [
            'item',
            'clEnq',
            'CNPJProd',
            'cSelo',
            'qSelo',
            'cEnq',
            'CST',
            'vIPI',
            'vBC',
            'pIPI',
            'qUnid',
            'vUnid'
        ];
        $std = $this->equilizeParameters($std, $possible);

        //totalizador
        try {
            $this->stdTot->vIPI += (float) $std->vIPI;
        } catch (\Exception $e) {
        }

        $ipi = $this->dom->createElement('IPI');

        $this->dom->addChild(
            $ipi,
            "CNPJProd",
            $std->CNPJProd,
            false,
            "[item $std->item] CNPJ do produtor da mercadoria, quando diferente do emitente. "
                . "Somente para os casos de exportação direta ou indireta."
        );

        $this->dom->addChild(
            $ipi,
            "cSelo",
            $std->cSelo,
            false,
            "[item $std->item] Código do selo de controle IPI"
        );

        $this->dom->addChild(
            $ipi,
            "clEnq",
            $std->clEnq,
            false,
            "[item $std->item] Classe de enquadramento do IPI para Cigarros e Bebidas"
        );


        $this->dom->addChild(
            $ipi,
            "qSelo",
            $std->qSelo,
            false,
            "[item $std->item] Quantidade de selo de controle"
        );
        $this->dom->addChild(
            $ipi,
            "cEnq",
            $std->cEnq,
            true,
            "[item $std->item] Código de Enquadramento Legal do IPI"
        );
        if ($std->CST == '00' || $std->CST == '49' || $std->CST == '50' || $std->CST == '99') {
            $ipiTrib = $this->dom->createElement('IPITrib');
            $this->dom->addChild(
                $ipiTrib,
                "CST",
                $std->CST,
                true,
                "[item $std->item] Código da situação tributária do IPI"
            );
            $this->dom->addChild(
                $ipiTrib,
                "vBC",
                $std->vBC,
                false,
                "[item $std->item] Valor da BC do IPI"
            );
            $this->dom->addChild(
                $ipiTrib,
                "pIPI",
                $std->pIPI,
                false,
                "[item $std->item] Alíquota do IPI"
            );
            $this->dom->addChild(
                $ipiTrib,
                "qUnid",
                $std->qUnid,
                false,
                "[item $std->item] Quantidade total na unidade padrão para tributação (somente para os "
                    . "produtos tributados por unidade)"
            );
            $this->dom->addChild(
                $ipiTrib,
                "vUnid",
                $std->vUnid,
                false,
                "[item $std->item] Valor por Unidade Tributável"
            );
            $this->dom->addChild(
                $ipiTrib,
                "vIPI",
                $std->vIPI,
                true,
                "[item $std->item] Valor do IPI"
            );
            $ipi->appendChild($ipiTrib);
        } else {
            $ipINT = $this->dom->createElement('IPINT');
            $this->dom->addChild(
                $ipINT,
                "CST",
                $std->CST,
                true,
                "[item $std->item] Código da situação tributária do IPINT"
            );
            $ipi->appendChild($ipINT);
        }
        $this->aIPI[$std->item] = $ipi;
        return $ipi;
    }

    /**
     * Grupo Imposto de Importação P01 pai M01
     * tag NFe/infNFe/det[]/imposto/II
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagII(stdClass $std)
    {
        $possible = [
            'item',
            'vBC',
            'vDespAdu',
            'vII',
            'vIOF'
        ];
        $std = $this->equilizeParameters($std, $possible);

        //totalizador
        try {
            $this->stdTot->vII += (float) $std->vII;
        } catch (\Exception $e) {
        }

        $tii = $this->dom->createElement('II');
        $this->dom->addChild(
            $tii,
            "vBC",
            number_format($std->vBC, 2, '.', ''),
            true,
            "[item $std->item] Valor BC do Imposto de Importação"
        );
        $this->dom->addChild(
            $tii,
            "vDespAdu",
            number_format($std->vDespAdu, 2, '.', ''),
            true,
            "[item $std->item] Valor despesas aduaneiras"
        );
        $this->dom->addChild(
            $tii,
            "vII",
            number_format($std->vII, 2, '.', ''),
            true,
            "[item $std->item] Valor Imposto de Importação"
        );
        $this->dom->addChild(
            $tii,
            "vIOF",
            number_format($std->vIOF, 2, '.', ''),
            true,
            "[item $std->item] Valor Imposto sobre Operações Financeiras"
        );
        $this->aII[$std->item] = $tii;
        return $tii;
    }

    /**
     * Grupo PIS Q01 pai M01
     * tag NFe/infNFe/det[]/imposto/PIS
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagPIS(stdClass $std)
    {
        $possible = [
            'item',
            'CST',
            'vBC',
            'pPIS',
            'vPIS',
            'qBCProd',
            'vAliqProd'
        ];

        $std = $this->equilizeParameters($std, $possible);

        //totalizador

        try {

            $this->stdTot->vPIS += $std->vPIS;
        } catch (\Exception $e) {
        }

        switch ($std->CST) {
            case '01':
            case '02':
                $pisItem = $this->dom->createElement('PISAliq');
                $this->dom->addChild(
                    $pisItem,
                    'CST',
                    $std->CST,
                    true,
                    "[item $std->item] Código de Situação Tributária do PIS"
                );
                $this->dom->addChild(
                    $pisItem,
                    'vBC',
                    $std->vBC,
                    true,
                    "[item $std->item] Valor da Base de Cálculo do PIS"
                );
                $this->dom->addChild(
                    $pisItem,
                    'pPIS',
                    $std->pPIS,
                    true,
                    "[item $std->item] Alíquota do PIS (em percentual)"
                );
                $this->dom->addChild(
                    $pisItem,
                    'vPIS',
                    $std->vPIS == '' ? 0.00 : $std->vPIS,
                    true,
                    "[item $std->item] Valor do PIS"
                );
                break;
            case '03':
                $pisItem = $this->dom->createElement('PISQtde');
                $this->dom->addChild(
                    $pisItem,
                    'CST',
                    $std->CST,
                    true,
                    "[item $std->item] Código de Situação Tributária do PIS"
                );
                $this->dom->addChild(
                    $pisItem,
                    'qBCProd',
                    $std->qBCProd,
                    true,
                    "[item $std->item] Quantidade Vendida"
                );
                $this->dom->addChild(
                    $pisItem,
                    'vAliqProd',
                    $std->vAliqProd,
                    true,
                    "[item $std->item] Alíquota do PIS (em reais)"
                );
                $this->dom->addChild(
                    $pisItem,
                    'vPIS',
                    $std->vPIS == '' ? 0.00 : $std->vPIS,
                    true,
                    "[item $std->item] Valor do PIS"
                );
                break;
            case '04':
            case '05':
            case '06':
            case '07':
            case '08':
            case '09':
                $pisItem = $this->dom->createElement('PISNT');
                $this->dom->addChild(
                    $pisItem,
                    'CST',
                    $std->CST,
                    true,
                    "[item $std->item] Código de Situação Tributária do PIS"
                );
                break;
            case '49':
            case '50':
            case '51':
            case '52':
            case '53':
            case '54':
            case '55':
            case '56':
            case '60':
            case '61':
            case '62':
            case '63':
            case '64':
            case '65':
            case '66':
            case '67':
            case '70':
            case '71':
            case '72':
            case '73':
            case '74':
            case '75':
            case '98':
            case '99':
                $pisItem = $this->dom->createElement('PISOutr');
                $this->dom->addChild(
                    $pisItem,
                    'CST',
                    $std->CST,
                    true,
                    "[item $std->item] Código de Situação Tributária do PIS"
                );
                $this->dom->addChild(
                    $pisItem,
                    'vBC',
                    $std->vBC,
                    ($std->vBC !== null) ? true : false,
                    "[item $std->item] Valor da Base de Cálculo do PIS"
                );
                $this->dom->addChild(
                    $pisItem,
                    'pPIS',
                    $std->pPIS,
                    ($std->pPIS !== null) ? true : false,
                    "[item $std->item] Alíquota do PIS (em percentual)"
                );
                $this->dom->addChild(
                    $pisItem,
                    'qBCProd',
                    $std->qBCProd,
                    ($std->qBCProd !== null) ? true : false,
                    "[item $std->item] Quantidade Vendida"
                );
                $this->dom->addChild(
                    $pisItem,
                    'vAliqProd',
                    $std->vAliqProd,
                    ($std->vAliqProd !== null) ? true : false,
                    "[item $std->item] Alíquota do PIS (em reais)"
                );
                $this->dom->addChild(
                    $pisItem,
                    'vPIS',
                    $std->vPIS == '' ? 0.00 : $std->vPIS,
                    true,
                    "[item $std->item] Valor do PIS"
                );
                break;
        }
        $pis = $this->dom->createElement('PIS');
        if (isset($pisItem)) {
            $pis->appendChild($pisItem);
        }
        $this->aPIS[$std->item] = $pis;
        return $pis;
    }

    /**
     * Grupo PIS Substituição Tributária R01 pai M01
     * tag NFe/infNFe/det[]/imposto/PISST (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagPISST(stdClass $std)
    {
        $possible = [
            'item',
            'vPIS',
            'vBC',
            'pPIS',
            'qBCProd',
            'vAliqProd',
            'indSomaPISST'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $pisst = $this->dom->createElement('PISST');
        $this->dom->addChild(
            $pisst,
            'vBC',
            $std->vBC,
            true,
            "[item $std->item] Valor da Base de Cálculo do PIS"
        );
        $this->dom->addChild(
            $pisst,
            'pPIS',
            $std->pPIS,
            true,
            "[item $std->item] Alíquota do PIS (em percentual)"
        );
        $this->dom->addChild(
            $pisst,
            'qBCProd',
            $std->qBCProd,
            true,
            "[item $std->item] Quantidade Vendida"
        );
        $this->dom->addChild(
            $pisst,
            'vAliqProd',
            $std->vAliqProd,
            true,
            "[item $std->item] Alíquota do PIS (em reais)"
        );
        $this->dom->addChild(
            $pisst,
            'vPIS',
            $std->vPIS,
            true,
            "[item $std->item] Valor do PIS"
        );

        $this->dom->addChild(
            $pisst,
            'indSomaPISST',
            $std->indSomaPISST,
            false,
            "[item $std->item] Indicador de soma do PIS ST"
        );

        $this->aPISST[$std->item] = $pisst;
        return $pisst;
    }

    /**
     * Grupo COFINS S01 pai M01
     * tag det[item]/imposto/COFINS (opcional)
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagCOFINS(stdClass $std)
    {
        $possible = [
            'item',
            'CST',
            'vBC',
            'pCOFINS',
            'vCOFINS',
            'qBCProd',
            'vAliqProd'
        ];
        $std = $this->equilizeParameters($std, $possible);

        //totalizador
        try {
            $this->stdTot->vCOFINS += (float) $std->vCOFINS;
        } catch (\Exception $e) {
        }

        switch ($std->CST) {
            case '01':
            case '02':
                $confinsItem = $this->buildCOFINSAliq($std);
                break;
            case '03':
                $confinsItem = $this->dom->createElement('COFINSQtde');
                $this->dom->addChild(
                    $confinsItem,
                    'CST',
                    $std->CST,
                    true,
                    "[item $std->item] Código de Situação Tributária da COFINS"
                );
                $this->dom->addChild(
                    $confinsItem,
                    'qBCProd',
                    $std->qBCProd,
                    true,
                    "[item $std->item] Quantidade Vendida"
                );
                $this->dom->addChild(
                    $confinsItem,
                    'vAliqProd',
                    $std->vAliqProd,
                    true,
                    "[item $std->item] Alíquota do COFINS (em reais)"
                );
                $this->dom->addChild(
                    $confinsItem,
                    'vCOFINS',
                    $std->vCOFINS,
                    true,
                    "[item $std->item] Valor do COFINS"
                );
                break;
            case '04':
            case '05':
            case '06':
            case '07':
            case '08':
            case '09':
                $confinsItem = $this->buildCOFINSNT($std);
                break;
            case '49':
            case '50':
            case '51':
            case '52':
            case '53':
            case '54':
            case '55':
            case '56':
            case '60':
            case '61':
            case '62':
            case '63':
            case '64':
            case '65':
            case '66':
            case '67':
            case '70':
            case '71':
            case '72':
            case '73':
            case '74':
            case '75':
            case '98':
            case '99':
                $confinsItem = $this->buildCOFINSoutr($std);
                break;
        }
        $confins = $this->dom->createElement('COFINS');
        if (isset($confinsItem)) {
            $confins->appendChild($confinsItem);
        }
        $this->aCOFINS[$std->item] = $confins;
        return $confins;
    }

    /**
     * Grupo COFINS Substituição Tributária T01 pai M01
     * tag NFe/infNFe/det[]/imposto/COFINSST (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagCOFINSST(stdClass $std)
    {
        $possible = [
            'item',
            'vCOFINS',
            'vBC',
            'pCOFINS',
            'qBCProd',
            'vAliqProd'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $cofinsst = $this->dom->createElement("COFINSST");
        $this->dom->addChild(
            $cofinsst,
            "vBC",
            $std->vBC,
            false,
            "[item $std->item] Valor da Base de Cálculo da COFINS"
        );
        $this->dom->addChild(
            $cofinsst,
            "pCOFINS",
            $std->pCOFINS,
            false,
            "[item $std->item] Alíquota da COFINS (em percentual)"
        );
        $this->dom->addChild(
            $cofinsst,
            "qBCProd",
            $std->qBCProd,
            false,
            "[item $std->item] Quantidade Vendida"
        );
        $this->dom->addChild(
            $cofinsst,
            "vAliqProd",
            $std->vAliqProd,
            false,
            "[item $std->item] Alíquota da COFINS (em reais)"
        );
        $this->dom->addChild(
            $cofinsst,
            "vCOFINS",
            $std->vCOFINS,
            true,
            "[item $std->item] Valor da COFINS"
        );
        $this->aCOFINSST[$std->item] = $cofinsst;
        return $cofinsst;
    }



    /**
     * Grupo ISSQN U01 pai M01
     * tag NFe/infNFe/det[]/imposto/ISSQN (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagISSQN(stdClass $std)
    {
        $possible = [
            'item',
            'vBC',
            'vAliq',
            'vISSQN',
            'cMunFG',
            'cListServ',
            'vDeducao',
            'vOutro',
            'vDescIncond',
            'vDescCond',
            'vISSRet',
            'indISS',
            'cServico',
            'cMun',
            'cPais',
            'nProcesso',
            'indIncentivo'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $issqn = $this->dom->createElement("ISSQN");
        $this->dom->addChild(
            $issqn,
            "vBC",
            $std->vBC,
            true,
            "[item $std->item] Valor da Base de Cálculo do ISSQN"
        );
        $this->dom->addChild(
            $issqn,
            "vAliq",
            $std->vAliq,
            true,
            "[item $std->item] Alíquota do ISSQN"
        );
        $this->dom->addChild(
            $issqn,
            "vISSQN",
            $std->vISSQN,
            true,
            "[item $std->item] Valor do ISSQN"
        );
        $this->dom->addChild(
            $issqn,
            "cMunFG",
            $std->cMunFG,
            true,
            "[item $std->item] Código do município de ocorrência do fato gerador do ISSQN"
        );
        $this->dom->addChild(
            $issqn,
            "cListServ",
            $std->cListServ,
            true,
            "[item $std->item] Item da Lista de Serviços"
        );
        $this->dom->addChild(
            $issqn,
            "vDeducao",
            $std->vDeducao,
            false,
            "[item $std->item] Valor dedução para redução da Base de Cálculo"
        );
        $this->dom->addChild(
            $issqn,
            "vOutro",
            $std->vOutro,
            false,
            "[item $std->item] Valor outras retenções"
        );
        $this->dom->addChild(
            $issqn,
            "vDescIncond",
            $std->vDescIncond,
            false,
            "[item $std->item] Valor desconto incondicionado"
        );
        $this->dom->addChild(
            $issqn,
            "vDescCond",
            $std->vDescCond,
            false,
            "[item $std->item] Valor desconto condicionado"
        );
        $this->dom->addChild(
            $issqn,
            "vISSRet",
            $std->vISSRet,
            false,
            "[item $std->item] Valor retenção ISS"
        );
        $this->dom->addChild(
            $issqn,
            "indISS",
            $std->indISS,
            true,
            "[item $std->item] Indicador da exigibilidade do ISS"
        );
        $this->dom->addChild(
            $issqn,
            "cServico",
            $std->cServico,
            false,
            "[item $std->item] Código do serviço prestado dentro do município"
        );
        $this->dom->addChild(
            $issqn,
            "cMun",
            $std->cMun,
            false,
            "[item $std->item] Código do Município de incidência do imposto"
        );
        $this->dom->addChild(
            $issqn,
            "cPais",
            $std->cPais,
            false,
            "[item $std->item] Código do País onde o serviço foi prestado"
        );
        $this->dom->addChild(
            $issqn,
            "nProcesso",
            $std->nProcesso,
            false,
            "[item $std->item] Número do processo judicial ou administrativo de suspensão da exigibilidade"
        );
        $this->dom->addChild(
            $issqn,
            "indIncentivo",
            $std->indIncentivo,
            true,
            "[item $std->item] Indicador de incentivo Fiscal"
        );
        $this->aISSQN[$std->item] = $issqn;
        return $issqn;
    }

    /**
     * Informação do Imposto devolvido U50 pai H01
     * tag NFe/infNFe/det[]/impostoDevol (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagimpostoDevol(stdClass $std)
    {
        $possible = [
            'item',
            'pDevol',
            'vIPIDevol'
        ];

        $std = $this->equilizeParameters($std, $possible);

        //totalizador
        try {
            $this->stdTot->vIPIDevol += (float) $std->vIPIDevol;
        } catch (\Exception $e) {
        }

        $impostoDevol = $this->dom->createElement("impostoDevol");
        $this->dom->addChild(
            $impostoDevol,
            "pDevol",
            $std->pDevol,
            true,
            "[item $std->item] Percentual da mercadoria devolvida"
        );
        $parent = $this->dom->createElement("IPI");
        $this->dom->addChild(
            $parent,
            "vIPIDevol",
            $std->vIPIDevol,
            true,
            "[item $std->item] Valor do IPI devolvido"
        );
        $impostoDevol->appendChild($parent);
        $this->aImpostoDevol[$std->item] = $impostoDevol;
        return $impostoDevol;
    }

    /**
     * Grupo Totais referentes ao ICMS W02 pai W01
     * tag NFe/infNFe/total/ICMSTot
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagICMSTot(stdClass $std)
    {
        $this->buildTotal();
        $vProdLiqTot = !empty($std->vProdLiqTot) ? $std->vProdLiqTot : (!empty($this->stdTot->vProdLiqTot) ? $this->stdTot->vProdLiqTot : null);
        if (!empty($vProdLiqTot)) {
            $this->dom->addChild(
                $this->total,
                "vProdLiqTot",
                $this->transformMoney($vProdLiqTot, 2, '.', ''),
                false,
                "Valor Total Líquido dos Produtos ou Serviços (sem tributos)"
            );
        }
        $vBC = !empty($std->vBC) ? $std->vBC : $this->stdTot->vBC;
        $vICMS = !empty($std->vICMS) ? $std->vICMS : $this->stdTot->vICMS;
        $vICMSDeson = !empty($std->vICMSDeson) ? $std->vICMSDeson : $this->stdTot->vICMSDeson;
        $vBCST = !empty($std->vBCST) ? $std->vBCST : $this->stdTot->vBCST;
        $vST = !empty($std->vST) ? $std->vST : $this->stdTot->vST;
        $vProd = !empty($std->vProd) ? $std->vProd : $this->stdTot->vProd;
        $vFrete = !empty($std->vFrete) ? $std->vFrete : $this->stdTot->vFrete;
        $vSeg = !empty($std->vSeg) ? $std->vSeg : $this->stdTot->vSeg;
        $vDesc = !empty($std->vDesc) ? $std->vDesc : $this->stdTot->vDesc;
        $vII = !empty($std->vII) ? $std->vII : $this->stdTot->vII;
        $vIPI = !empty($std->vIPI) ? $std->vIPI : $this->stdTot->vIPI;
        $vPIS = !empty($std->vPIS) ? $std->vPIS : $this->stdTot->vPIS;
        $vCOFINS = !empty($std->vCOFINS) ? $std->vCOFINS : $this->stdTot->vCOFINS;
        $vOutro = !empty($std->vOutro) ? $std->vOutro : $this->stdTot->vOutro;
        $vNF = !empty($std->vNF) ? $std->vNF : $this->stdTot->vNF;
        $vIPIDevol = !empty($std->vIPIDevol) ? $std->vIPIDevol : $this->stdTot->vIPIDevol;
        $vTotTrib = !empty($std->vTotTrib) ? $std->vTotTrib : $this->stdTot->vTotTrib;
        $vFCP = !empty($std->vFCP) ? $std->vFCP : $this->stdTot->vFCP;
        $vFCPST = !empty($std->vFCPST) ? $std->vFCPST : $this->stdTot->vFCPST;
        $vFCPSTRet = !empty($std->vFCPSTRet) ? $std->vFCPSTRet : $this->stdTot->vFCPSTRet;
        $vFCPUFDest = !empty($std->vFCPUFDest) ? $std->vFCPUFDest : $this->stdTot->vFCPUFDest;
        $vICMSUFDest = !empty($std->vICMSUFDest) ? $std->vICMSUFDest : $this->stdTot->vICMSUFDest;
        $vICMSUFRemet = !empty($std->vICMSUFRemet) ? $std->vICMSUFRemet : $this->stdTot->vICMSUFRemet;
        $qBCMono = !empty($std->qBCMono) ? $std->qBCMono : $this->stdTot->qBCMono;
        $vICMSMono = !empty($std->vICMSMono) ? $std->vICMSMono : $this->stdTot->vICMSMono;
        $qBCMonoReten = !empty($std->qBCMonoReten) ? $std->qBCMonoReten : $this->stdTot->qBCMonoReten;
        $vICMSMonoReten = !empty($std->vICMSMonoReten) ? $std->vICMSMonoReten : $this->stdTot->vICMSMonoReten;
        $qBCMonoRet = !empty($std->qBCMonoRet) ? $std->qBCMonoRet : $this->stdTot->qBCMonoRet;
        $vICMSMonoRet = !empty($std->vICMSMonoRet) ? $std->vICMSMonoRet : $this->stdTot->vICMSMonoRet;

        //campos opcionais incluir se maior que zero

        $vFCPUFDest = ($vFCPUFDest > 0) ? $this->transformMoney($vFCPUFDest, 2, '.', '') : null;
        $vICMSUFDest = ($vICMSUFDest > 0) ? $this->transformMoney($vICMSUFDest, 2, '.', '') : null;
        $vICMSUFRemet = ($vICMSUFRemet > 0) ? $this->transformMoney($vICMSUFRemet, 2, '.', '') : null;
        $vTotTrib = ($vTotTrib > 0) ? $this->transformMoney($vTotTrib, 2, '.', '') : null;

        //campos especificos por layout
        if ($this->version == '3.10') {
            //campos inexistentes no 3.10
            $vFCP = null;
            $vFCPST = null;
            $vFCPSTRet = null;
            $vIPIDevol = null;
        } else {
            //campos obrigatórios para 4.00
            $vFCP = $this->transformMoney($vFCP, 2, '.', '');
            $vFCPST = $this->transformMoney($vFCPST, 2, '.', '');
            $vFCPSTRet = $this->transformMoney($vFCPSTRet, 2, '.', '');
            $vIPIDevol = $this->transformMoney($vIPIDevol, 2, '.', '');
        }
        $ICMSTot = $this->dom->createElement("ICMSTot");
        $this->dom->addChild(
            $ICMSTot,
            "vBC",
            $this->transformMoney($vBC, 2, '.', ''),
            true,
            "Base de Cálculo do ICMS"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vICMS",
            $this->transformMoney($vICMS, 2, '.', ''),
            true,
            "Valor Total do ICMS"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vICMSDeson",
            $this->transformMoney($vICMSDeson, 2, '.', ''),
            true,
            "Valor Total do ICMS desonerado"
        );

        if (!empty($std->vFCPUFDest)) {
            $this->dom->addChild(
                $ICMSTot,
                "vFCPUFDest",
                $std->vFCPUFDest,
                true,
                "Valor total do ICMS relativo ao Fundo de Combate à Pobreza(FCP) "
                    . "para a UF de destino"
            );
        }

        if (!empty($std->vICMSUFDest)) {
            $this->dom->addChild(
                $ICMSTot,
                "vICMSUFDest",
                $std->vICMSUFDest,
                true,
                "Valor total do ICMS de partilha para a UF do destinatário"
            );
        }

        if (!empty($std->vICMSUFRemet)) {
            $this->dom->addChild(
                $ICMSTot,
                "vICMSUFRemet",
                $std->vICMSUFRemet,
                true,
                "Valor total do ICMS de partilha para a UF do remetente"
            );
        }

        //incluso no layout 4.00
        $this->dom->addChild(
            $ICMSTot,
            "vFCP",
            $vFCP,
            false,
            "Valor total do ICMS relativo ao Fundo de Combate à Pobreza(FCP) "
                . "para a UF de destino"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vBCST",
            $this->transformMoney($vBCST, 2, '.', ''),
            true,
            "Base de Cálculo do ICMS ST"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vST",
            $this->transformMoney($vST, 2, '.', ''),
            true,
            "Valor Total do ICMS ST"
        );
        //incluso na 4.00
        $this->dom->addChild(
            $ICMSTot,
            "vFCPST",
            $vFCPST,
            false, //true para 4.00
            "Valor Total do FCP (Fundo de Combate à Pobreza) "
                . "retido por substituição tributária"
        );
        //incluso na 4.00
        $this->dom->addChild(
            $ICMSTot,
            "vFCPSTRet",
            $vFCPSTRet,
            false, //true para 4.00
            "Valor Total do FCP retido anteriormente por "
                . "Substituição Tributária"
        );

        //incluso NT 2023.001-1.10
        $this->dom->addChild(
            $ICMSTot,
            "qBCMono",
            $this->conditionalNumberFormatting(!empty($qBCMono) ? $qBCMono : null),
            false,
            "Valor total da quantidade tributada do ICMS monofásico próprio"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vICMSMono",
            $this->conditionalNumberFormatting(!empty($vICMSMono) ? $vICMSMono : null),
            false,
            "Valor total do ICMS monofásico próprio"
        );
        $this->dom->addChild(
            $ICMSTot,
            "qBCMonoReten",
            $this->conditionalNumberFormatting(!empty($qBCMonoReten) ? $qBCMonoReten : null),
            false,
            "Valor total da quantidade tributada do ICMS monofásico sujeito a retenção"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vICMSMonoReten",
            $this->conditionalNumberFormatting(!empty($vICMSMonoReten) ? $vICMSMonoReten : null),
            false,
            "Valor total do ICMS monofásico sujeito a retenção"
        );
        $this->dom->addChild(
            $ICMSTot,
            "qBCMonoRet",
            $this->conditionalNumberFormatting(!empty($qBCMonoRet) ? $qBCMonoRet : null),
            false,
            "Valor total da quantidade tributada do ICMS monofásico retido anteriormente"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vICMSMonoRet",
            $this->conditionalNumberFormatting(!empty($vICMSMonoRet) ? $vICMSMonoRet : null),
            false,
            "Valor total do ICMS monofásico retido anteriormente"
        );

        $this->dom->addChild(
            $ICMSTot,
            "vProd",
            $this->transformMoney($vProd, 2, '.', ''),
            true,
            "Valor Total dos produtos e serviços"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vFrete",
            $this->transformMoney($vFrete, 2, '.', ''),
            true,
            "Valor Total do Frete"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vSeg",
            $this->transformMoney($vSeg, 2, '.', ''),
            true,
            "Valor Total do Seguro"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vDesc",
            $this->transformMoney($vDesc, 2, '.', ''),
            true,
            "Valor Total do Desconto"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vII",
            $this->transformMoney($vII, 2, '.', ''),
            true,
            "Valor Total do II"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vIPI",
            $this->transformMoney($vIPI, 2, '.', ''),
            true,
            "Valor Total do IPI"
        );
        //incluso 4.00
        $this->dom->addChild(
            $ICMSTot,
            "vIPIDevol",
            $vIPIDevol,
            false,
            "Valor Total do IPI"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vPIS",
            $this->transformMoney($vPIS, 2, '.', ''),
            true,
            "Valor do PIS"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vCOFINS",
            $this->transformMoney($vCOFINS, 2, '.', ''),
            true,
            "Valor da COFINS"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vOutro",
            $this->transformMoney($vOutro, 2, '.', ''),
            true,
            "Outras Despesas acessórias"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vNF",
            $this->transformMoney($vNF, 2, '.', ''),
            true,
            "Valor Total da NF-e"
        );
        $this->dom->addChild(
            $ICMSTot,
            "vTotTrib",
            $vTotTrib,
            false,
            "Valor aproximado total de tributos federais, estaduais e municipais."
        );
        $this->dom->appChild($this->total, $ICMSTot, '');
        return $ICMSTot;
    }

    /**
     * Grupo Totais referentes ao ISSQN W17 pai W01
     * tag NFe/infNFe/total/ISSQNTot (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagISSQNTot(stdClass $std)
    {
        $possible = [
            'vServ',
            'vBC',
            'vISS',
            'vPIS',
            'vCOFINS',
            'dCompet',
            'vDeducao',
            'vOutro',
            'vDescIncond',
            'vDescCond',
            'vISSRet',
            'cRegTrib'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $this->buildTotal();
        $ISSQNTot = $this->dom->createElement("ISSQNtot");
        $this->dom->addChild(
            $ISSQNTot,
            "vServ",
            $std->vServ,
            false,
            "Valor total dos Serviços sob não incidência ou não tributados pelo ICMS"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vBC",
            $std->vBC,
            false,
            "Valor total Base de Cálculo do ISS"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vISS",
            $std->vISS,
            false,
            "Valor total do ISS"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vPIS",
            $std->vPIS,
            false,
            "Valor total do PIS sobre serviços"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vCOFINS",
            $std->vCOFINS,
            false,
            "Valor total da COFINS sobre serviços"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "dCompet",
            $std->dCompet,
            true,
            "Data da prestação do serviço"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vDeducao",
            $std->vDeducao,
            false,
            "Valor total dedução para redução da Base de Cálculo"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vOutro",
            $std->vOutro,
            false,
            "Valor total outras retenções"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vDescIncond",
            $std->vDescIncond,
            false,
            "Valor total desconto incondicionado"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vDescCond",
            $std->vDescCond,
            false,
            "Valor total desconto condicionado"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "vISSRet",
            $std->vISSRet,
            false,
            "Valor total retenção ISS"
        );
        $this->dom->addChild(
            $ISSQNTot,
            "cRegTrib",
            $std->cRegTrib,
            false,
            "Código do Regime Especial de Tributação"
        );
        $this->dom->appChild($this->total, $ISSQNTot, '');
        return $ISSQNTot;
    }

    /**
     * Grupo Retenções de Tributos W23 pai W01
     * tag NFe/infNFe/total/reTrib (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagretTrib(stdClass $std)
    {
        $possible = [
            'vRetPIS',
            'vRetCOFINS',
            'vRetCSLL',
            'vBCIRRF',
            'vIRRF',
            'vBCRetPrev',
            'vRetPrev'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $retTrib = $this->dom->createElement("retTrib");
        $this->dom->addChild(
            $retTrib,
            "vRetPIS",
            $std->vRetPIS,
            false,
            "Valor Retido de PIS"
        );
        $this->dom->addChild(
            $retTrib,
            "vRetCOFINS",
            $std->vRetCOFINS,
            false,
            "Valor Retido de COFINS"
        );
        $this->dom->addChild(
            $retTrib,
            "vRetCSLL",
            $std->vRetCSLL,
            false,
            "Valor Retido de CSLL"
        );
        $this->dom->addChild(
            $retTrib,
            "vBCIRRF",
            $std->vBCIRRF,
            false,
            "Base de Cálculo do IRRF"
        );
        $this->dom->addChild(
            $retTrib,
            "vIRRF",
            $std->vIRRF,
            false,
            "Valor Retido do IRRF"
        );
        $this->dom->addChild(
            $retTrib,
            "vBCRetPrev",
            $std->vBCRetPrev,
            false,
            "Base de Cálculo da Retenção da Previdência Social"
        );
        $this->dom->addChild(
            $retTrib,
            "vRetPrev",
            $std->vRetPrev,
            false,
            "Valor da Retenção da Previdência Social"
        );
        $this->dom->appChild($this->total, $retTrib, '');
        return $retTrib;
    }

    /** 
     * create tag ISTot [W24] 
     */

    public function tagISTot(stdClass $std)
    {
        $possible = [
            'vIS'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $ISTot = $this->dom->createElement("ISTot");

        $this->dom->addChild(
            $ISTot,
            "vIS",
            $std->vIS,
            true,
            "Valor total do imposto sobre serviços de telecomunicações - IST"
        );

        $this->dom->appChild($this->total, $ISTot, '');

        return $ISTot;
    }

    /**
     * create tag IBSCBSTot [W25]
     */

    public function tagTotISIBSCBS(stdClass $std)
    {

        $possible = [
            'vBCIBSCBS'
        ];

        $isIBSTot = false;

        $std = $this->equilizeParameters($std, $possible);

        $IBSCBSTot = $this->dom->createElement("IBSCBSTot");

        if ($std->vBCIBSCBS !== null && $std->vBCIBSCBS !== '') {
            $isIBSTot = true;
        }

        $this->dom->addChild(
            $IBSCBSTot,
            "vBCIBSCBS",
            $std->vBCIBSCBS,
            false,
            "Valor total da base de cálculo do imposto sobre serviços de comunicação - IBSC"
        );

        if (isset($std->gIBS) and !empty($std->gIBS)) {

            $isIBSTot = true;

            $possible = [
                'vIBS',
                'vCredPres',
                'vCredPresCondSus'
            ];

            $std->gIBS = $this->equilizeParameters($std->gIBS, $possible);

            $gIBS = $this->dom->createElement("gIBS");

            if (isset($std->gIBS->gIBSUF) && !empty($std->gIBS->gIBSUF)) {

                $possible = [
                    'vDif',
                    'vDevTrib',
                    'vIBSUF'
                ];

                $std->gIBS->gIBSUF = $this->equilizeParameters($std->gIBS->gIBSUF, $possible);

                $gIBSUF = $this->dom->createElement("gIBSUF");

                $this->dom->addChild(
                    $gIBSUF,
                    "vDif",
                    $std->gIBS->gIBSUF->vDif,
                    true,
                    "Valor total da diferença apurada do imposto sobre serviços de comunicação - IBS"
                );

                $this->dom->addChild(
                    $gIBSUF,
                    "vDevTrib",
                    $std->gIBS->gIBSUF->vDevTrib,
                    true,
                    "Valor total do imposto sobre serviços de comunicação - IBS a recolher"
                );

                $this->dom->addChild(
                    $gIBSUF,
                    "vIBSUF",
                    $std->gIBS->gIBSUF->vIBSUF,
                    true,
                    "Valor total do imposto sobre serviços de comunicação - IBS devido à UF"
                );

                $gIBS->appendChild($gIBSUF);
            }

            if (isset($std->gIBS->gIBSMun) && !empty($std->gIBS->gIBSMun)) {

                $isIBSTot = true;

                $possible = [
                    'vDif',
                    'vDevTrib',
                    'vIBSMun'
                ];

                $std->gIBS->gIBSMun = $this->equilizeParameters($std->gIBS->gIBSMun, $possible);

                $gIBSMun = $this->dom->createElement("gIBSMun");

                $this->dom->addChild(
                    $gIBSMun,
                    "vDif",
                    $std->gIBS->gIBSMun->vDif,
                    true,
                    "Valor total da diferença apurada do imposto sobre serviços de comunicação - IBS"
                );

                $this->dom->addChild(
                    $gIBSMun,
                    "vDevTrib",
                    $std->gIBS->gIBSMun->vDevTrib,
                    true,
                    "Valor total do imposto sobre serviços de comunicação - IBS a recolher"
                );

                $this->dom->addChild(
                    $gIBSMun,
                    "vIBSMun",
                    $std->gIBS->gIBSMun->vIBSMun,
                    true,
                    "Valor total do imposto sobre serviços de comunicação - IBS devido ao Município"
                );

                $gIBS->appendChild($gIBSMun);
            }

            $this->dom->addChild(
                $gIBS,
                "vIBS",
                $std->gIBS->vIBS,
                true,
                "Valor total do imposto sobre serviços de comunicação - IBS"
            );

            $this->dom->addChild(
                $gIBS,
                "vCredPres",
                $std->gIBS->vCredPres,
                true,
                "Valor total do crédito presumido do imposto sobre serviços de comunicação - IBS"
            );

            $this->dom->addChild(
                $gIBS,
                "vCredPresCondSus",
                $std->gIBS->vCredPresCondSus,
                true,
                "Valor total do crédito presumido condicionado e suspenso do imposto sobre serviços de comunicação - IBS"
            );

            $IBSCBSTot->appendChild($gIBS);
        }

        if (isset($std->gCBS) and !empty($std->gCBS)) {

            $isIBSTot = true;

            $possible = [
                'vDif',
                'vDevTrib',
                'vCBS',
                'vCredPres',
                'vCredPresCondSus'
            ];

            $std->gCBS = $this->equilizeParameters($std->gCBS, $possible);

            $gCBS = $this->dom->createElement("gCBS");

            $this->dom->addChild(
                $gCBS,
                "vDif",
                $std->gCBS->vDif,
                true,
                "Valor total da diferença apurada da Contribuição para o Custeio da Iluminação Pública - CBS"
            );

            $this->dom->addChild(
                $gCBS,
                "vDevTrib",
                $std->gCBS->vDevTrib,
                true,
                "Valor total da Contribuição para o Custeio da Iluminação Pública - CBS a recolher"
            );

            $this->dom->addChild(
                $gCBS,
                "vCBS",
                $std->gCBS->vCBS,
                true,
                "Valor total da Contribuição para o Custeio da Iluminação Pública - CBS"
            );

            $this->dom->addChild(
                $gCBS,
                "vCredPres",
                $std->gCBS->vCredPres,
                true,
                "Valor total do crédito presumido da Contribuição para o Custeio da Iluminação Pública - CBS"
            );

            $this->dom->addChild(
                $gCBS,
                "vCredPresCondSus",
                $std->gCBS->vCredPresCondSus,
                true,
                "Valor total do crédito presumido condicionado e suspenso da Contribuição para o Custeio da Iluminação Pública - CBS"
            );

            $IBSCBSTot->appendChild($gCBS);
        }

        if (isset($std->gMono) and !empty($std->gMono)) {

            $isIBSTot = true;

            $possible = [
                'vIBSMono',
                'vCBSMono',
                'vIBSMonoReten',
                'vCBSMonoReten',
                'vIBSMonoRet',
                'vCBSMonoRet'
            ];

            $std->gMono = $this->equilizeParameters($std->gMono, $possible);

            $gMono = $this->dom->createElement("gMono");

            $this->dom->addChild(
                $gMono,
                "vIBSMono",
                $std->gMono->vIBSMono,
                false,
                "Valor total do imposto sobre serviços de comunicação - IBS monofásico próprio"
            );

            $this->dom->addChild(
                $gMono,
                "vCBSMono",
                $std->gMono->vCBSMono,
                false,
                "Valor total da Contribuição para o Custeio da Iluminação Pública - CBS monofásico próprio"
            );

            $this->dom->addChild(
                $gMono,
                "vIBSMonoReten",
                $std->gMono->vIBSMonoReten,
                false,
                "Valor total do imposto sobre serviços de comunicação - IBS monofásico sujeito a retenção"
            );

            $this->dom->addChild(
                $gMono,
                "vCBSMonoReten",
                $std->gMono->vCBSMonoReten,
                false,
                "Valor total da Contribuição para o Custeio da Iluminação Pública - CBS monofásico sujeito a retenção"
            );

            $this->dom->addChild(
                $gMono,
                "vIBSMonoRet",
                $std->gMono->vIBSMonoRet,
                false,
                "Valor total do imposto sobre serviços de comunicação - IBS monofásico retido anteriormente"
            );

            $this->dom->addChild(
                $gMono,
                "vCBSMonoRet",
                $std->gMono->vCBSMonoRet,
                false,
                "Valor total da Contribuição para o Custeio da Iluminação Pública - CBS monofásico retido anteriormente"
            );

            $IBSCBSTot->appendChild($gMono);
        }

        if (isset($std->gEstornoCred) and !empty($std->gEstornoCred)) {

            $isIBSTot = true;

            $possible = [
                'vIBSEstCred',
                'vCBSEstCred',
            ];

            $std->gEstornoCred = $this->equilizeParameters($std->gEstornoCred, $possible);

            $gEstornoCred = $this->dom->createElement("gEstornoCred");

            $this->dom->addChild(
                $gEstornoCred,
                "vIBSEstCred",
                $std->gEstornoCred->vIBSEstCred,
                true,
                "Valor total do IBS estornado"
            );

            $this->dom->addChild(
                $gEstornoCred,
                "vCBSEstCred",
                $std->gEstornoCred->vCBSEstCred,
                true,
                "Valor total da CBS estornada"
            );

            $IBSCBSTot->appendChild($gEstornoCred);
        }

        if (isset($std->gTribSN) and !empty($std->gTribSN)) {
            $isIBSTot = true;

            $possible = [
                'vIBSSN',
                'vCBSSN',
            ];

            $std->gTribSN = $this->equilizeParameters($std->gTribSN, $possible);

            $gTribSN = $this->dom->createElement("gTribSN");

            $this->dom->addChild(
                $gTribSN,
                "vIBSSN",
                $std->gTribSN->vIBSSN,
                true,
                "Valor Total do IBS para os Optantes do Simples Nacional"
            );

            $this->dom->addChild(
                $gTribSN,
                "vCBSSN",
                $std->gTribSN->vCBSSN,
                true,
                "Valor Total da CBS para os Optantes do Simples Nacional"
            );

            $IBSCBSTot->appendChild($gTribSN);
        }

        if ($isIBSTot)
            $this->dom->appChild($this->total, $IBSCBSTot, 'Valores totais da NF com IBS / CBS');

        if (isset($std->vNFTot) and !empty($std->vNFTot)) {
            $this->dom->addChild(
                $this->total,
                "vNFTot",
                $std->vNFTot,
                false,
                "Valor Total da NF considerando os impostos por fora IBS, CBS e IS"
            );
        }
    }

    /**
     * Grupo Totais da NF-e vProdLiqTot W01a pai W01
     * tag NFe/infNFe/total/vProdLiqTot
     * @param stdClass $std
     * @return void
     */
    public function tagvProdLiqTot(stdClass $std)
    {
        if (!isset($std->vProdLiqTot) || $std->vProdLiqTot === '' || $std->vProdLiqTot === null) {
            return;
        }
        $this->buildTotal();
        $existingTot = $this->total->getElementsByTagName("vProdLiqTot");
        while ($existingTot->length > 0) {
            $this->total->removeChild($existingTot->item(0));
        }
        $node = $this->total->getElementsByTagName("ICMSTot")->item(0);
        $vProdLiqTot = $this->dom->createElement("vProdLiqTot", $this->transformMoney($std->vProdLiqTot, 2, '.', ''));
        if ($node) {
            $this->total->insertBefore($vProdLiqTot, $node);
        } else {
            $this->total->appendChild($vProdLiqTot);
        }
    }

    /**
     * Grupo Informações do Transporte X01 pai A01
     * tag NFe/infNFe/transp (obrigatório)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagtransp(stdClass $std)
    {
        $this->transp = $this->dom->createElement("transp");
        $this->dom->addChild(
            $this->transp,
            "modFrete",
            $std->modFrete,
            true,
            "Modalidade do frete"
        );
        return $this->transp;
    }

    /**
     * Grupo Transportador X03 pai X01
     * tag NFe/infNFe/transp/tranporta (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagtransporta(stdClass $std)
    {
        $possible = [
            'xNome',
            'IE',
            'xEnder',
            'xMun',
            'UF',
            'CNPJ',
            'CPF'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $transporta = $this->dom->createElement("transporta");
        $this->dom->addChild(
            $transporta,
            "CNPJ",
            $std->CNPJ,
            false,
            "CNPJ do Transportador"
        );
        $this->dom->addChild(
            $transporta,
            "CPF",
            $std->CPF,
            false,
            "CPF do Transportador"
        );
        $this->dom->addChild(
            $transporta,
            "xNome",
            $std->xNome,
            false,
            "Razão Social ou nome do Transportador"
        );
        $this->dom->addChild(
            $transporta,
            "IE",
            $std->IE,
            false,
            "Inscrição Estadual do Transportador"
        );
        $this->dom->addChild(
            $transporta,
            "xEnder",
            $std->xEnder,
            false,
            "Endereço Completo do Transportador"
        );
        $this->dom->addChild(
            $transporta,
            "xMun",
            $std->xMun,
            false,
            "Nome do município do Transportador"
        );
        $this->dom->addChild(
            $transporta,
            "UF",
            $std->UF,
            false,
            "Sigla da UF do Transportador"
        );
        $this->dom->appChild(
            $this->transp,
            $transporta,
            'A tag transp deveria ter sido carregada primeiro.'
        );
        $this->dom->appChild($this->transp, $transporta, "Inclusão do node vol");
        return $transporta;
    }

    /**
     * Grupo Retenção ICMS transporte X11 pai X01
     * tag NFe/infNFe/transp/retTransp (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagretTransp(stdClass $std)
    {
        $possible = [
            'vServ',
            'vBCRet',
            'pICMSRet',
            'vICMSRet',
            'CFOP',
            'cMunFG'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $retTransp = $this->dom->createElement("retTransp");
        $this->dom->addChild(
            $retTransp,
            "vServ",
            $std->vServ,
            true,
            "Valor do Serviço"
        );
        $this->dom->addChild(
            $retTransp,
            "vBCRet",
            $std->vBCRet,
            true,
            "BC da Retenção do ICMS"
        );
        $this->dom->addChild(
            $retTransp,
            "pICMSRet",
            $std->pICMSRet,
            true,
            "Alíquota da Retenção"
        );
        $this->dom->addChild(
            $retTransp,
            "vICMSRet",
            $std->vICMSRet,
            true,
            "Valor do ICMS Retido"
        );
        $this->dom->addChild(
            $retTransp,
            "CFOP",
            $std->CFOP,
            true,
            "CFOP"
        );
        $this->dom->addChild(
            $retTransp,
            "cMunFG",
            $std->cMunFG,
            true,
            "Código do município de ocorrência do fato gerador do ICMS do transporte"
        );
        $this->dom->appChild(
            $this->transp,
            $retTransp,
            'A tag transp deveria ter sido carregada primeiro.'
        );
        return $retTransp;
    }

    /**
     * Grupo Veículo Transporte X18 pai X17.1
     * tag NFe/infNFe/transp/veicTransp (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagveicTransp(stdClass $std)
    {
        $possible = [
            'placa',
            'UF',
            'RNTC'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $veicTransp = $this->dom->createElement("veicTransp");
        $this->dom->addChild(
            $veicTransp,
            "placa",
            $std->placa,
            true,
            "Placa do Veículo"
        );
        $this->dom->addChild(
            $veicTransp,
            "UF",
            $std->UF,
            false,
            "Sigla da UF do Veículo"
        );
        $this->dom->addChild(
            $veicTransp,
            "RNTC",
            $std->RNTC,
            false,
            "Registro Nacional de Transportador de Carga (ANTT) do Veículo"
        );
        $this->dom->appChild(
            $this->transp,
            $veicTransp,
            'A tag transp deveria ter sido carregada primeiro.'
        );
        return $veicTransp;
    }

    /**
     * Grupo Reboque X22 pai X17.1
     * tag NFe/infNFe/transp/reboque (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagreboque(stdClass $std)
    {
        $possible = [
            'placa',
            'UF',
            'RNTC'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $reboque = $this->dom->createElement("reboque");
        $this->dom->addChild(
            $reboque,
            "placa",
            $std->placa,
            true,
            "Placa do Veículo Reboque"
        );
        $this->dom->addChild(
            $reboque,
            "UF",
            $std->UF,
            true,
            "Sigla da UF do Veículo Reboque"
        );
        $this->dom->addChild(
            $reboque,
            "RNTC",
            $std->RNTC,
            false,
            "Registro Nacional de Transportador de Carga (ANTT) do Veículo Reboque"
        );
        $this->dom->appChild(
            $this->transp,
            $reboque,
            'A tag transp deveria ter sido carregada primeiro.'
        );
        return $reboque;
    }

    /**
     * Campo Vagao X25a pai X01
     * tag NFe/infNFe/transp/vagao (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagvagao(stdClass $std)
    {
        $possible = [
            'vagao'
        ];
        $std = $this->equilizeParameters($std, $possible);
        $this->dom->addChild(
            $this->transp,
            "vagao",
            $std->vagao,
            false,
            "Identificação do vagão do Veículo Reboque"
        );
    }

    /**
     * Campo Balsa X25b pai X01
     * tag NFe/infNFe/transp/balsa (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagbalsa(stdClass $std)
    {
        $possible = [
            'balsa'
        ];
        $std = $this->equilizeParameters($std, $possible);
        $this->dom->addChild(
            $this->transp,
            "balsa",
            $std->balsa,
            false,
            "Identificação da balsa do Veículo Reboque"
        );
    }

    /**
     * Grupo Volumes X26 pai X01
     * tag NFe/infNFe/transp/vol (opcional)
     * @param  stdClass $std
     * @return DOMElement
     */
    public function tagvol(stdClass $std)
    {
        $possible = [
            'item',
            'qVol',
            'esp',
            'marca',
            'nVol',
            'pesoL',
            'pesoB'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $vol = $this->dom->createElement("vol");
        $this->dom->addChild(
            $vol,
            "qVol",
            $std->qVol,
            false,
            "Quantidade de volumes transportados"
        );
        $this->dom->addChild(
            $vol,
            "esp",
            $std->esp,
            false,
            "Espécie dos volumes transportados"
        );
        $this->dom->addChild(
            $vol,
            "marca",
            $std->marca,
            false,
            "Marca dos volumes transportados"
        );
        $this->dom->addChild(
            $vol,
            "nVol",
            $std->nVol,
            false,
            "Numeração dos volumes transportados"
        );
        $this->dom->addChild(
            $vol,
            "pesoL",
            $std->pesoL,
            false,
            "Peso Líquido (em kg) dos volumes transportados"
        );
        $this->dom->addChild(
            $vol,
            "pesoB",
            $std->pesoB,
            false,
            "Peso Bruto (em kg) dos volumes transportados"
        );
        $this->aVol[$std->item] = $vol;
        return $vol;
    }

    /**
     * Grupo Lacres X33 pai X26
     * tag NFe/infNFe/transp/vol/lacres (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function taglacres(stdClass $std)
    {
        $lacre = $this->dom->createElement("lacres");
        $this->dom->addChild(
            $lacre,
            "nLacre",
            $std->nLacre,
            true,
            "Número dos Lacres"
        );
        $this->dom->appChild($this->aVol[$std->item], $lacre, "Inclusão do node lacres");
        return $lacre;
    }

    /**
     * Node vol
     */
    protected function buildVol()
    {
        foreach ($this->aVol as $num => $vol) {
            $this->dom->appChild($this->transp, $vol, "Inclusão do node vol");
        }
    }

    /**
     * Grupo Pagamento Y pai A01
     * NOTA: Ajustado para NT2016_002_v1.30
     * tag NFe/infNFe/pag (obrigatorio na NT2016_002_v1.30)
     * Obrigatório para 55 e 65
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagpag($std)
    {
        $pag = $this->dom->createElement("pag");
        //incluso no layout 4.00
        $vTroco = !empty($std->vTroco) ? $std->vTroco : null;
        $this->dom->addChild(
            $pag,
            "vTroco",
            $vTroco,
            false,
            "Valor do troco"
        );
        return $this->aPag[] = $pag;
    }

    /**
     * Grupo de Formas de Pagamento YA01a pai YA01
     * NOTA: Ajuste NT_2016_002_v1.30
     * NOTA: Ajuste NT_2016_002_v1 51
     * tag NFe/infNFe/pag/detPag
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagdetPag($std)
    {
        $possible = [
            'indPag',
            'tPag',
            'vPag',
            'xPag',
            'dPag',
            'CNPJPag',
            'UFPag',
        ];

        $std = $this->equilizeParameters($std, $possible);

        //padrão para layout 4.00
        $detPag = $this->dom->createElement("detPag");
        if ($std->indPag != '') {
            $this->dom->addChild(
                $detPag,
                "indPag",
                $std->indPag,
                true,
                "Indicador da Forma de Pagamento"
            );
        }

        $this->dom->addChild(
            $detPag,
            "tPag",
            $std->tPag,
            true,
            "Forma de pagamento"
        );
        $this->dom->addChild(
            $detPag,
            "xPag",
            $std->xPag,
            false,
            "Descrição do Meio de Pagamento"
        );
        $this->dom->addChild(
            $detPag,
            "vPag",
            $std->vPag,
            true,
            "Valor do Pagamento"
        );
        $this->dom->addChild(
            $detPag,
            "dPag",
            $std->dPag,
            false,
            "Data do Pagamento"
        );
        $this->dom->addChild(
            $detPag,
            "CNPJPag",
            $std->CNPJPag,
            false,
            "CNPJ transacional do pagamento"
        );
        $this->dom->addChild(
            $detPag,
            "UFPag",
            $std->UFPag,
            false,
            "UF do CNPJ do estabelecimento onde o pagamento foi processado/transacionado/recebido"
        );

        $n = count($this->aPag);

        $node = $this->aPag[$n - 1]->getElementsByTagName("vTroco")->item(0);
        if (!empty($node)) {
            $this->aPag[$n - 1]->insertBefore($detPag, $node);
        } else {
            $this->dom->appChild($this->aPag[$n - 1], $detPag, 'Falta tag "Pag"');
        }

        $this->detPag = $detPag;

        return $detPag;
    }

    /**
     * Grupo de Informações do Intermediador da Transação YB
     * NOTA: Ajuste NT_2020_006_v1.10
     * tag NFe/infNFe/infIntermed
     * @param stdClass $std
     * @return DOMElement
     */
    public function buildInfIntermed($std)
    {

        $possible = [
            'CNPJ',
            'idCadIntTran',
        ];

        $std = $this->equilizeParameters($std, $possible);

        $infIntermed = $this->dom->createElement("infIntermed");

        $this->dom->addChild(
            $infIntermed,
            "CNPJ",
            $std->CNPJ,
            true,
            "CNPJ do Intermediador da Transação (agenciador, plataforma de delivery, marketplace e similar) de serviços e de negócios."
        );

        $this->dom->addChild(
            $infIntermed,
            "idCadIntTran",
            $std->idCadIntTran,
            true,
            "Identificador cadastrado no intermediador"
        );

        $this->infIntermed =  $infIntermed;

        return $infIntermed;
    }

    /**
     * Grupo de Formas de Pagamento YA04 pai YA
     * NOTA: Ajuste nt_2016_002_v1.30
     * tag NFe/infNFe/pag/detPag/card
     * @param stdClass $std
     * @return DOMElement
     */

    public function tagCard($std)
    {

        $possible = [
            'tpIntegra',
            'CNPJ',
            'tBand',
            'cAut',
            'CNPJReceb',
            'idTermPag',
        ];

        $std = $this->equilizeParameters($std, $possible);

        $card = $this->dom->createElement("card");

        $this->dom->addChild(
            $card,
            "tpIntegra",
            $std->tpIntegra,
            true,
            "Tipo de Integração para pagamento"
        );

        $this->dom->addChild(
            $card,
            "CNPJ",
            $std->CNPJ,
            false,
            "CNPJ da Credenciadora de cartão de crédito e/ou débito"
        );

        $this->dom->addChild(
            $card,
            "tBand",
            $std->tBand,
            false,
            "Bandeira da operadora de cartão de crédito e/ou débito"
        );

        $this->dom->addChild(
            $card,
            "cAut",
            $std->cAut,
            false,
            "Número de autorização da operação cartão de crédito e/ou débito"
        );

        $this->dom->addChild(
            $card,
            "CNPJReceb",
            $std->CNPJReceb,
            false,
            "CNPJ do beneficiário do pagamento"
        );

        $this->dom->addChild(
            $card,
            "idTermPag",
            $std->idTermPag,
            false,
            "Identificador do terminal de pagamento"
        );

        $this->dom->appChild($this->detPag, $card, "Inclusão do node Card");
    }

    /**
     * Grupo Fatura Y02 pai Y01
     * tag NFe/infNFe/cobr/fat (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagfat(stdClass $std)
    {
        $possible = [
            'nFat',
            'vOrig',
            'vDesc',
            'vLiq'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $this->buildCobr();
        $fat = $this->dom->createElement("fat");
        $this->dom->addChild(
            $fat,
            "nFat",
            $std->nFat,
            false,
            "Número da Fatura"
        );
        $this->dom->addChild(
            $fat,
            "vOrig",
            $std->vOrig,
            false,
            "Valor Original da Fatura"
        );
        $this->dom->addChild(
            $fat,
            "vDesc",
            $std->vDesc,
            false,
            "Valor do desconto"
        );
        $this->dom->addChild(
            $fat,
            "vLiq",
            $std->vLiq,
            false,
            "Valor Líquido da Fatura"
        );
        $this->dom->appChild($this->cobr, $fat);
        return $fat;
    }

    /**
     * Grupo Duplicata Y07 pai Y02
     * tag NFe/infNFe/cobr/fat/dup (opcional)
     * É necessário criar a tag fat antes de criar as duplicatas
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagdup(stdClass $std)
    {
        $possible = [
            'nDup',
            'dVenc',
            'vDup'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $this->buildCobr();
        $dup = $this->dom->createElement("dup");
        $this->dom->addChild(
            $dup,
            "nDup",
            $std->nDup,
            false,
            "Número da Duplicata"
        );
        $this->dom->addChild(
            $dup,
            "dVenc",
            $std->dVenc,
            false,
            "Data de vencimento"
        );
        $this->dom->addChild(
            $dup,
            "vDup",
            $std->vDup,
            true,
            "Valor da duplicata"
        );
        $this->dom->appChild($this->cobr, $dup, 'Inclui duplicata na tag cobr');
        return $dup;
    }

    /**
     * Grupo de Informações Adicionais Z01 pai A01
     * tag NFe/infNFe/infAdic (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function taginfAdic(stdClass $std)
    {

        $possible = ['infAdFisco', 'infCpl'];
        $std = $this->equilizeParameters($std, $possible);

        $this->buildInfAdic();
        $this->dom->addChild(
            $this->infAdic,
            "infAdFisco",
            $std->infAdFisco,
            false,
            "Informações Adicionais de Interesse do Fisco"
        );
        $this->dom->addChild(
            $this->infAdic,
            "infCpl",
            Strings::replaceSpecialsChars($std->infCpl),
            false,
            "Informações Complementares de interesse do Contribuinte"
        );
        return $this->infAdic;
    }

    /**
     * Grupo Campo de uso livre do contribuinte Z04 pai Z01
     * tag NFe/infNFe/infAdic/obsCont (opcional)
     * O método taginfAdic deve ter sido carregado antes
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagobsCont(stdClass $std)
    {
        $possible = ['xCampo', 'xTexto'];
        $std = $this->equilizeParameters($std, $possible);

        $this->buildInfAdic();
        $obsCont = $this->dom->createElement("obsCont");
        $obsCont->setAttribute("xCampo", $std->xCampo);
        $this->dom->addChild(
            $obsCont,
            "xTexto",
            $std->xTexto,
            true,
            "Conteúdo do campo"
        );
        $this->dom->appChild($this->infAdic, $obsCont, '');
        return $obsCont;
    }

    /**
     * Grupo Campo de uso livre do Fisco Z07 pai Z01
     * tag NFe/infNFe/infAdic/obsFisco (opcional)
     * O método taginfAdic deve ter sido carregado antes
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagobsFisco(stdClass $std)
    {
        $possible = ['xCampo', 'xTexto'];
        $std = $this->equilizeParameters($std, $possible);

        $this->buildInfAdic();
        $obsFisco = $this->dom->createElement("obsFisco");
        $obsFisco->setAttribute("xCampo", $std->xCampo);
        $this->dom->addChild(
            $obsFisco,
            "xTexto",
            $std->xTexto,
            true,
            "Conteúdo do campo"
        );
        $this->dom->appChild($this->infAdic, $obsFisco, '');
        return $obsFisco;
    }

    /**
     * Grupo Processo referenciado Z10 pai Z01 (NT2012.003)
     * tag NFe/infNFe/procRef (opcional)
     * O método taginfAdic deve ter sido carregado antes
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagprocRef($std)
    {
        $possible = ['nProc', 'indProc'];
        $std = $this->equilizeParameters($std, $possible);

        $this->buildInfAdic();
        $procRef = $this->dom->createElement("procRef");
        $this->dom->addChild(
            $procRef,
            "nProc",
            $std->nProc,
            true,
            "Identificador do processo ou ato concessório"
        );
        $this->dom->addChild(
            $procRef,
            "indProc",
            $std->indProc,
            true,
            "Indicador da origem do processo"
        );
        $this->dom->appChild($this->infAdic, $procRef, '');
        return $procRef;
    }

    /**
     * Grupo Exportação ZA01 pai A01
     * tag NFe/infNFe/exporta (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagexporta(stdClass $std)
    {
        $possible = ['UFSaidaPais', 'xLocExporta', 'xLocDespacho'];
        $std = $this->equilizeParameters($std, $possible);

        $this->exporta = $this->dom->createElement("exporta");
        $this->dom->addChild(
            $this->exporta,
            "UFSaidaPais",
            $std->UFSaidaPais,
            true,
            "Sigla da UF de Embarque ou de transposição de fronteira"
        );
        $this->dom->addChild(
            $this->exporta,
            "xLocExporta",
            $std->xLocExporta,
            true,
            "Descrição do Local de Embarque ou de transposição de fronteira"
        );
        $this->dom->addChild(
            $this->exporta,
            "xLocDespacho",
            $std->xLocDespacho,
            false,
            "Descrição do local de despacho"
        );
        return $this->exporta;
    }

    /**
     * Grupo Compra ZB01 pai A01
     * tag NFe/infNFe/compra (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagcompra(stdClass $std)
    {
        $possible = ['xNEmp', 'xPed', 'xCont'];
        $std = $this->equilizeParameters($std, $possible);

        $this->compra = $this->dom->createElement("compra");
        $this->dom->addChild(
            $this->compra,
            "xNEmp",
            $std->xNEmp,
            false,
            "Nota de Empenho"
        );
        $this->dom->addChild(
            $this->compra,
            "xPed",
            $std->xPed,
            false,
            "Pedido"
        );
        $this->dom->addChild(
            $this->compra,
            "xCont",
            $std->xCont,
            false,
            "Contrato"
        );
        return $this->compra;
    }

    /**
     * Grupo Cana ZC01 pai A01
     * tag NFe/infNFe/cana (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagcana(stdClass $std)
    {
        $possible = [
            'safra',
            'ref',
            'qTotMes',
            'qTotAnt',
            'qTotGer',
            'vFor',
            'vTotDed',
            'vLiqFor'
        ];
        $std = $this->equilizeParameters($std, $possible);

        $this->cana = $this->dom->createElement("cana");
        $this->dom->addChild(
            $this->cana,
            "safra",
            $std->safra,
            true,
            "Identificação da safra"
        );
        $this->dom->addChild(
            $this->cana,
            "ref",
            $std->ref,
            true,
            "Mês e ano de referência"
        );
        $this->dom->addChild(
            $this->cana,
            "qTotMes",
            $std->qTotMes,
            true,
            "Quantidade Total do Mês"
        );
        $this->dom->addChild(
            $this->cana,
            "qTotAnt",
            $std->qTotAnt,
            true,
            "Quantidade Total Anterior"
        );
        $this->dom->addChild(
            $this->cana,
            "qTotGer",
            $std->qTotGer,
            true,
            "Quantidade Total Geral"
        );
        $this->dom->addChild(
            $this->cana,
            "vFor",
            $std->vFor,
            true,
            "Valor dos Fornecimentos"
        );
        $this->dom->addChild(
            $this->cana,
            "vTotDed",
            $std->vTotDed,
            true,
            "Valor Total da Dedução"
        );
        $this->dom->addChild(
            $this->cana,
            "vLiqFor",
            $std->vLiqFor,
            true,
            "Valor Líquido dos Fornecimentos"
        );
        return $this->cana;
    }

    /**
     * Grupo Fornecimento diário de cana ZC04 pai ZC01
     * tag NFe/infNFe/cana/forDia
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagforDia(stdClass $std)
    {
        $forDia = $this->dom->createElement("forDia");
        $forDia->setAttribute("dia", $std->dia);
        $this->dom->addChild(
            $forDia,
            "qtde",
            $std->qtde,
            true,
            "Quantidade"
        );
        $qTotMes = $this->cana->getElementsByTagName('qTotMes')->item(0);
        $this->cana->insertBefore($forDia, $qTotMes);
        return $forDia;
    }

    /**
     * Grupo Deduções – Taxas e Contribuições ZC10 pai ZC01
     * tag NFe/infNFe/cana/deduc (opcional)
     * @param stdClass $std
     * @return DOMElement
     */
    public function tagdeduc(stdClass $std)
    {
        $possible = ['xDed', 'vDed'];
        $std = $this->equilizeParameters($std, $possible);

        $deduc = $this->dom->createElement("deduc");
        $this->dom->addChild(
            $deduc,
            "xDed",
            $std->xDed,
            true,
            "Descrição da Dedução"
        );
        $this->dom->addChild(
            $deduc,
            "vDed",
            $std->vDed,
            true,
            "Valor da Dedução"
        );
        $vFor = $this->cana->getElementsByTagName('vFor')->item(0);
        $this->cana->insertBefore($deduc, $vFor);
        return $deduc;
    }

    /**
     * Informações suplementares da Nota Fiscal
     * @param stdClass $std
     * @return DOMElement
     */
    public function taginfNFeSupl(stdClass $std)
    {
        $possible = ['qrcode', 'urlChave'];
        $std = $this->equilizeParameters($std, $possible);

        $infNFeSupl = $this->dom->createElement("infNFeSupl");
        $nodeqr = $infNFeSupl->appendChild($this->dom->createElement('qrCode'));
        $nodeqr->appendChild($this->dom->createCDATASection($std->qrcode));
        //incluido no layout 4.00
        $std->urlChave = !empty($std->urlChave) ? $std->urlChave : null;
        $this->dom->addChild(
            $infNFeSupl,
            "urlChave",
            $std->urlChave,
            false,
            "URL de consulta por chave de acesso a ser impressa no DANFE NFC-e"
        );
        $this->infNFeSupl = $infNFeSupl;
        return $infNFeSupl;
    }

    /**
     * Informações do Responsável técnico ZD01 pai A01
     * tag NFe/infNFe/infRespTec (opcional)
     * @param stdClass $std
     * @return DOMElement
     * @throws RuntimeException
     */
    public function taginfRespTec(stdClass $std)
    {
        $possible = [
            'CNPJ',
            'xContato',
            'email',
            'fone',
            'CSRT',
            'idCSRT',
            'hashCSRT'
        ];

        $std = $this->equilizeParameters($std, $possible);
        $infRespTec = $this->dom->createElement("infRespTec");
        $this->dom->addChild(
            $infRespTec,
            "CNPJ",
            $std->CNPJ,
            true,
            "Informar o CNPJ da pessoa jurídica responsável pelo sistema "
                . "utilizado na emissão do documento fiscal eletrônico"
        );
        $this->dom->addChild(
            $infRespTec,
            "xContato",
            $std->xContato,
            true,
            "Informar o nome da pessoa a ser contatada na empresa desenvolvedora "
                . "do sistema utilizado na emissão do documento fiscal eletrônico"
        );
        $this->dom->addChild(
            $infRespTec,
            "email",
            $std->email,
            true,
            "Informar o e-mail da pessoa a ser contatada na empresa "
                . "desenvolvedora do sistema."
        );
        $this->dom->addChild(
            $infRespTec,
            "fone",
            $std->fone,
            true,
            "Informar o telefone da pessoa a ser contatada na empresa "
                . "desenvolvedora do sistema."
        );
        if (!empty($std->idCSRT)) {

            $this->dom->addChild(
                $infRespTec,
                "idCSRT",
                $std->idCSRT,
                true,
                "Identificador do CSRT utilizado para montar o hash do CSRT"
            );
        }

        if (!empty($std->CSRT)) {

            $this->csrt = $std->CSRT;

            $this->dom->addChild(
                $infRespTec,
                "hashCSRT",
                $this->hashCSRT($std->CSRT),
                true,
                "hash do CSRT"
            );
        } else if (!empty($std->hashCSRT)) {
            $this->dom->addChild(
                $infRespTec,
                "hashCSRT",
                $std->hashCSRT,
                true,
                "hash do CSRT"
            );
        }

        $this->infRespTec = $infRespTec;
        return $infRespTec;
    }

    /**
     * Tag raiz da NFe
     * tag NFe DOMNode
     * Função chamada pelo método [ monta ]
     *
     * @return DOMElement
     */
    protected function buildNFe()
    {
        if (empty($this->NFe)) {
            $this->NFe = $this->dom->createElement("NFe");
            $this->NFe->setAttribute("xmlns", "http://www.portalfiscal.inf.br/nfe");
        }
        return $this->NFe;
    }

    /**
     * Informação de Documentos Fiscais referenciados BA01 pai B01
     * tag NFe/infNFe/ide/NFref
     * Podem ser criados até 500 desses Nodes por NFe
     * Função chamada pelos métodos
     * [tagrefNFe] [tagrefNF] [tagrefNFP]  [tagCTeref] [tagrefECF]
     */
    protected function buildNFref()
    {
        $this->aNFref[] = $this->dom->createElement("NFref");
        return count($this->aNFref);
    }

    /**
     * Insere dentro dentro das tags imposto o ICMS IPI II PIS COFINS ISSQN
     * tag NFe/infNFe/det[]/imposto
     * @return void
     */
    protected function buildImp()
    {
        foreach ($this->aImposto as $nItem => $imposto) {
            if (!empty($this->aICMS[$nItem])) {
                $this->dom->appChild($imposto, $this->aICMS[$nItem], "Inclusão do node ICMS");
            }
            if (!empty($this->aIPI[$nItem])) {
                $this->dom->appChild($imposto, $this->aIPI[$nItem], "Inclusão do node IPI");
            }
            if (!empty($this->aII[$nItem])) {
                $this->dom->appChild($imposto, $this->aII[$nItem], "Inclusão do node II");
            }
            if (!empty($this->aISSQN[$nItem])) {
                $this->dom->appChild($imposto, $this->aISSQN[$nItem], "Inclusão do node ISSQN");
            }
            if (!empty($this->aPIS[$nItem])) {
                $this->dom->appChild($imposto, $this->aPIS[$nItem], "Inclusão do node PIS");
            }
            if (!empty($this->aPISST[$nItem])) {
                $this->dom->appChild($imposto, $this->aPISST[$nItem], "Inclusão do node PISST");
            }
            if (!empty($this->aCOFINS[$nItem])) {
                $this->dom->appChild($imposto, $this->aCOFINS[$nItem], "Inclusão do node COFINS");
            }
            if (!empty($this->aCOFINSST[$nItem])) {
                $this->dom->appChild($imposto, $this->aCOFINSST[$nItem], "Inclusão do node COFINSST");
            }
            if (!empty($this->aICMSUFDest[$nItem])) {
                $this->dom->appChild($imposto, $this->aICMSUFDest[$nItem], "Inclusão do node ICMSUFDest");
            }
            if (!empty($this->aIS[$nItem])) {
                $this->dom->appChild($imposto, $this->aIS[$nItem], "Inclusão do node IS");
            }
            if (!empty($this->aIBSCBS[$nItem])) {
                $this->dom->appChild($imposto, $this->aIBSCBS[$nItem], "Inclusão do node IBSCBS");
            }
            $this->aImposto[$nItem] = $imposto;
        }
    }

    /**
     * Grupo COFINS tributado pela alíquota S02 pai S01
     * tag det/imposto/COFINS/COFINSAliq (opcional)
     * Função chamada pelo método [ tagCOFINS ]
     * @param stdClass $std
     * @return DOMElement
     */
    protected function buildCOFINSAliq($std)
    {
        $confinsAliq = $this->dom->createElement('COFINSAliq');
        $this->dom->addChild(
            $confinsAliq,
            'CST',
            $std->CST,
            true,
            "Código de Situação Tributária da COFINS"
        );
        $this->dom->addChild(
            $confinsAliq,
            'vBC',
            $std->vBC,
            true,
            "Valor da Base de Cálculo da COFINS"
        );
        $this->dom->addChild(
            $confinsAliq,
            'pCOFINS',
            $std->pCOFINS,
            true,
            "Alíquota da COFINS (em percentual)"
        );
        $this->dom->addChild(
            $confinsAliq,
            'vCOFINS',
            $std->vCOFINS,
            true,
            "Valor da COFINS"
        );
        return $confinsAliq;
    }

    /**
     * Grupo COFINS não tributado S04 pai S01
     * tag NFe/infNFe/det[]/imposto/COFINS/COFINSNT (opcional)
     * Função chamada pelo método [ tagCOFINS ]
     * @param stdClass $std
     * @return DOMElement
     */
    protected function buildCOFINSNT(stdClass $std)
    {
        $confinsnt = $this->dom->createElement('COFINSNT');
        $this->dom->addChild(
            $confinsnt,
            "CST",
            $std->CST,
            true,
            "Código de Situação Tributária da COFINS"
        );
        return $confinsnt;
    }

    /**
     * Create tag IS [UB]
     * UB|CSTIS|cClassTribIS|vBCIS|pIS|pISEspec|uTrib|qTrib|vIS|
     * @param stdClass $std
     * @return void
     */
    public function tagIS($std)
    {

        $possible = [
            'item',
            'CSTIS',
            'cClassTribIS',
            'vBCIS',
            'pIS',
            'adRemIS',
            'uTrib',
            'qTrib',
            'vIS'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $is = $this->dom->createElement("IS");

        $this->dom->addChild(
            $is,
            "CSTIS",
            $std->CSTIS,
            true,
            "Código de Situação Tributária do IS"
        );

        $this->dom->addChild(
            $is,
            "cClassTribIS",
            $std->cClassTribIS,
            true,
            "Código de Classificação Tributária do IS"
        );

        $this->dom->addChild(
            $is,
            "vBCIS",
            $std->vBCIS,
            false,
            "Valor da Base de Cálculo do IS"
        );

        $this->dom->addChild(
            $is,
            "pIS",
            $std->pIS,
            false,
            "Alíquota do IS (em percentual)"
        );

        $this->dom->addChild(
            $is,
            "adRemIS",
            $std->adRemIS,
            false,
            "Alíquota do Imposto Seletivo (por valor)"
        );

        $this->dom->addChild(
            $is,
            "uTrib",
            $std->uTrib,
            false,
            "Unidade Tributável"
        );

        $this->dom->addChild(
            $is,
            "qTrib",
            $std->qTrib,
            false,
            "Quantidade Tributável"
        );

        $this->dom->addChild(
            $is,
            "vIS",
            $std->vIS,
            true,
            "Valor do IS"
        );

        $this->aIS[$std->item] = $is;

        return $is;
    }

    /**
     * Create tag IBSCBS [UC]
     * UC|CST|cClassTrib|gIBSCBS|gIBSCBSMono|gTransfCred|gCredPresIBSZFM|
     * @param stdClass $std
     * @return void
     */

    public function tagIBSCBS($std)
    {

        $possible = [
            'item',
            'CST',
            'cClassTrib',
            'indDoacao'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $ibscbs = $this->dom->createElement("IBSCBS");

        $this->dom->addChild(
            $ibscbs,
            "CST",
            $std->CST,
            true,
            "Código de Situação Tributária do IBSCBS"
        );

        $this->dom->addChild(
            $ibscbs,
            "cClassTrib",
            $std->cClassTrib,
            true,
            "Código de Classificação Tributária do IBSCBS"
        );

        $this->dom->addChild(
            $ibscbs,
            "indDoacao",
            $std->indDoacao,
            false,
            "Indica a natureza da operação de doação, orientando a apuração e a geração de débitos ou estornos conforme o cenário"
        );

        $this->aIBSCBS[$std->item] = $ibscbs;

        return $ibscbs;
    }

    /**
     * Create tag gIBSCBS [UC01]
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gIBSCBS
     * @param stdClass $std
     * @return void
     */
    public function tagGIBSCBS($std)
    {

        $possible = [
            'item',
            'vBC',
            'vIBS',
            'vRedBCIBS',
            'vRedBCCBS',
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBS = $this->dom->createElement("gIBSCBS");

        $this->dom->addChild(
            $gIBSCBS,
            "vBC",
            $std->vBC,
            true,
            "Valor da Base de Cálculo do gIBSCBS"
        );

        if (
            ($std->vRedBCIBS !== null && $std->vRedBCIBS !== '') ||
            ($std->vRedBCCBS !== null && $std->vRedBCCBS !== '')
        ) {
            $gRedBC = $this->dom->createElement("gRedBC");

            $this->dom->addChild(
                $gRedBC,
                "vRedBCIBS",
                $std->vRedBCIBS,
                false,
                "Valor da Redução da base de cálculo do IBS"
            );

            $this->dom->addChild(
                $gRedBC,
                "vRedBCCBS",
                $std->vRedBCCBS,
                false,
                "Valor da Redução da base de cálculo da CBS"
            );

            $this->dom->appChild($gIBSCBS, $gRedBC, "Inclusão do node gRedBC");
        }

        $this->dom->addChild(
            $gIBSCBS,
            "vIBS",
            $std->vIBS,
            false,
            "Valor do IBS"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $this->dom->appChild($this->aIBSCBS[$std->item], $gIBSCBS, "Inclusão do node gIBSCBS");
        }

        return $gIBSCBS;
    }

    /**
     * Create tag gRedBC [UB16a] pai gIBSCBS
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gIBSCBS/gRedBC
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGRedBC($std)
    {
        $possible = [
            'item',
            'vRedBCIBS',
            'vRedBCCBS',
        ];

        $std = $this->equilizeParameters($std, $possible);

        if (
            ($std->vRedBCIBS === null || $std->vRedBCIBS === '') &&
            ($std->vRedBCCBS === null || $std->vRedBCCBS === '')
        ) {
            return null;
        }

        $gRedBC = $this->dom->createElement("gRedBC");

        $this->dom->addChild(
            $gRedBC,
            "vRedBCIBS",
            $std->vRedBCIBS,
            false,
            "Valor da Redução da base de cálculo do IBS"
        );

        $this->dom->addChild(
            $gRedBC,
            "vRedBCCBS",
            $std->vRedBCCBS,
            false,
            "Valor da Redução da base de cálculo da CBS"
        );

        if (isset($this->aIBSCBS[$std->item])) {
            $gIBSCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gIBSCBS")->item(0);
            if (!empty($gIBSCBS)) {
                $existing = $gIBSCBS->getElementsByTagName("gRedBC")->item(0);
                if (!empty($existing)) {
                    $gIBSCBS->replaceChild($gRedBC, $existing);
                } else {
                    $refNode = $gIBSCBS->getElementsByTagName("gIBSUF")->item(0);
                    if (empty($refNode)) {
                        $refNode = $gIBSCBS->getElementsByTagName("gIBSMun")->item(0);
                    }
                    if (empty($refNode)) {
                        $refNode = $gIBSCBS->getElementsByTagName("vIBS")->item(0);
                    }
                    if (!empty($refNode)) {
                        $gIBSCBS->insertBefore($gRedBC, $refNode);
                    } else {
                        $this->dom->appChild($gIBSCBS, $gRedBC, "Inclusão do node gRedBC");
                    }
                }
            }
        }

        return $gRedBC;
    }

    /**
     * create tag gIBSUF pai gIBSCBS
     */

    public function tagGIBSUF($std)
    {

        $possible = [
            'item',
            'pIBSUF',
            'pDif',
            'vDif',
            'vDevTrib',
            'pRedAliq',
            'pAliqEfet',
            'vIBSUF',
            'pDevTrib',
        ];

        $std = $this->equilizeParameters($std, $possible);

        $identificador = '<gIBSUF> - Grupo de informações do IBS na UF ';

        $gIBSUF = $this->dom->createElement("gIBSUF");

        $this->dom->addChild(
            $gIBSUF,
            "pIBSUF",
            $std->pIBSUF,
            true,
            $identificador . " - Aliquota do IBS de competência das UF"
        );

        if ($std->pDif != '' && $std->vDif != '') {

            $gDif = $this->dom->createElement("gDif");

            $this->dom->addChild(
                $gDif,
                "pDif",
                $std->pDif,
                true,
                $identificador . " - Percentual do Diferimento"
            );

            $this->dom->addChild(
                $gDif,
                "vDif",
                $std->vDif,
                true,
                $identificador . " - Valor do Diferimento"
            );

            $this->dom->appChild($gIBSUF, $gDif, "Inclusão do node gDif");
        }

        if ($std->vDevTrib != '') {
            $gDevTrib = $this->dom->createElement("gDevTrib");

            $this->dom->addChild(
                $gDevTrib,
                "pDevTrib",
                $std->pDevTrib,
                false,
                $identificador . " - Percentual de devolução do tributo, conforme LC 214/25 art. 118."
            );

            $this->dom->addChild(
                $gDevTrib,
                "vDevTrib",
                $std->vDevTrib,
                true,
                $identificador . " - Valor da Devolução de Tributos"
            );

            $this->dom->appChild($gIBSUF, $gDevTrib, "Inclusão do node gDevTrib");
        }

        if ($std->pRedAliq != '' && $std->pAliqEfet != '') {

            $gRed = $this->dom->createElement("gRed");

            $this->dom->addChild(
                $gRed,
                "pRedAliq",
                $std->pRedAliq,
                true,
                $identificador . " - Percentual de Redução da Alíquota"
            );

            $this->dom->addChild(
                $gRed,
                "pAliqEfet",
                $std->pAliqEfet,
                true,
                $identificador . " - Alíquota Efetiva"
            );

            $this->dom->appChild($gIBSUF, $gRed, "Inclusão do node gRed");
        }

        $this->dom->addChild(
            $gIBSUF,
            "vIBSUF",
            $std->vIBSUF,
            true,
            $identificador . " - Valor do IBS de competência das UF"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $gIBSCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gIBSCBS")->item(0);

            if (!empty($gIBSCBS)) {


                $node = $gIBSCBS->getElementsByTagName("vIBS")->item(0);

                if ($node) {
                    $gIBSCBS->insertBefore($gIBSUF, $node);
                } else {

                    $this->dom->appChild($gIBSCBS, $gIBSUF, "Inclusão do node gIBSUF");
                }
            }
        }
    }

    /**
     * create tag gIBSMun pai gIBSCBS
     */

    public function tagGIBSMun($std)
    {

        $possible = [
            'item',
            'pIBSMun',
            'pDif',
            'vDif',
            'vDevTrib',
            'pRedAliq',
            'pAliqEfet',
            'vIBSMun',
            'pDevTrib'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $identificador = '<gIBSMun> - Grupo de informações do IBS no Município ';

        $gIBSMun = $this->dom->createElement("gIBSMun");

        $this->dom->addChild(
            $gIBSMun,
            "pIBSMun",
            $std->pIBSMun,
            true,
            $identificador . " - Aliquota do IBS de competência das UF"
        );

        if ($std->pDif != '' && $std->vDif != '') {

            $gDif = $this->dom->createElement("gDif");

            $this->dom->addChild(
                $gDif,
                "pDif",
                $std->pDif,
                true,
                $identificador . " - Percentual do Diferimento"
            );

            $this->dom->addChild(
                $gDif,
                "vDif",
                $std->vDif,
                true,
                $identificador . " - Valor do Diferimento"
            );

            $this->dom->appChild($gIBSMun, $gDif, "Inclusão do node gDif");
        }

        if ($std->vDevTrib != '') {

            $gDevTrib = $this->dom->createElement("gDevTrib");

            $this->dom->addChild(
                $gDevTrib,
                "pDevTrib",
                $std->pDevTrib,
                false,
                $identificador . " - Valor da Devolução de Tributos"
            );

            $this->dom->addChild(
                $gDevTrib,
                "vDevTrib",
                $std->vDevTrib,
                true,
                $identificador . " - Valor da Devolução de Tributos"
            );

            $this->dom->appChild($gIBSMun, $gDevTrib, "Inclusão do node gDevTrib");
        }

        if ($std->pRedAliq != '' && $std->pAliqEfet != '') {

            $gRed = $this->dom->createElement("gRed");

            $this->dom->addChild(
                $gRed,
                "pRedAliq",
                $std->pRedAliq,
                true,
                $identificador . " - Percentual de Redução da Alíquota"
            );

            $this->dom->addChild(
                $gRed,
                "pAliqEfet",
                $std->pAliqEfet,
                true,
                $identificador . " - Alíquota Efetiva"
            );

            $this->dom->appChild($gIBSMun, $gRed, "Inclusão do node gRed");
        }

        $this->dom->addChild(
            $gIBSMun,
            "vIBSMun",
            $std->vIBSMun,
            true,
            $identificador . " - Valor do IBS Municipal"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $gIBSCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gIBSCBS")->item(0);

            if (!empty($gIBSCBS)) {


                $node = $gIBSCBS->getElementsByTagName("vIBS")->item(0);

                if ($node) {
                    $gIBSCBS->insertBefore($gIBSMun, $node);
                } else {

                    $this->dom->appChild($gIBSCBS, $gIBSMun, "Inclusão do node gIBSMun");
                }
            }
        }
    }
    /**
     * create tag gCBS [UC]
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gCBS
     * @param stdClass $std
     * @return void
     */
    public function tagGCBS($std)
    {

        $possible = [
            'item',
            'pCBS',
            'indTransicao408',
            'pDif',
            'vDif',
            'vDevTrib',
            'pRedAliq',
            'pAliqEfet',
            'vCBS',
            'pDevTrib'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gCBS = $this->dom->createElement("gCBS");

        $identificador = " - Grupo de informações do CBS ";

        $this->dom->addChild(
            $gCBS,
            "pCBS",
            $std->pCBS,
            true,
            "Valor da Base de Cálculo do GCBS"
        );

        $this->dom->addChild(
            $gCBS,
            "indTransicao408",
            $std->indTransicao408,
            false,
            $identificador . " - Indicador de que o fornecimento se enquadra na situação do Artigo 408 da LC 214/25"
        );

        if ($std->pDif != '' && $std->vDif != '') {

            $gDif = $this->dom->createElement("gDif");

            $this->dom->addChild(
                $gDif,
                "pDif",
                $std->pDif,
                true,
                $identificador . " - Percentual do Diferimento"
            );

            $this->dom->addChild(
                $gDif,
                "vDif",
                $std->vDif,
                true,
                $identificador . " - Valor do Diferimento"
            );

            $this->dom->appChild($gCBS, $gDif, "Inclusão do node gDif");
        }

        if ($std->vDevTrib != '') {
            $gDevTrib = $this->dom->createElement("gDevTrib");

            $this->dom->addChild(
                $gDevTrib,
                "pDevTrib",
                $std->pDevTrib,
                false,
                $identificador . " - Valor do tributo devolvido"
            );

            $this->dom->addChild(
                $gDevTrib,
                "vDevTrib",
                $std->vDevTrib,
                true,
                $identificador . " - Valor da Devolução de Tributos"
            );

            $this->dom->appChild($gCBS, $gDevTrib, "Inclusão do node gDevTrib");
        }

        if ($std->pRedAliq != '' && $std->pAliqEfet != '') {

            $gRed = $this->dom->createElement("gRed");

            $this->dom->addChild(
                $gRed,
                "pRedAliq",
                $std->pRedAliq,
                true,
                $identificador . " - Percentual de Redução da Alíquota"
            );

            $this->dom->addChild(
                $gRed,
                "pAliqEfet",
                $std->pAliqEfet,
                true,
                $identificador . " - Alíquota Efetiva"
            );

            $this->dom->appChild($gCBS, $gRed, "Inclusão do node gRed");
        }

        $this->dom->addChild(
            $gCBS,
            "vCBS",
            $std->vCBS,
            true,
            "Valor do CBS"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $gIBSCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gIBSCBS")->item(0);

            if (!empty($gIBSCBS)) {

                $this->dom->appChild($gIBSCBS, $gCBS, "Inclusão do node gCBS");
            }
        }

        return $gCBS;
    }

    /**
     * create tag gCBS [UC]
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gCBS/gALCZFMCBS
     * @param stdClass $std
     * @return void
     */
    public function tagGCBSALCZFMCBS($std)
    {

        $possible = [
            'item',
            'tpALCZFMCBS',
            'nProcSuframa',
            'pAliqEfetRegCBS',
            'vTribRegCBS'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gALCZFMCBS = $this->dom->createElement("gALCZFMCBS");

        $identificador = " - Grupo de operações em áreas incentivadas(ALC/ZFM) - CBS (alíquota zero) ";

        $this->dom->addChild(
            $gALCZFMCBS,
            "tpALCZFMCBS",
            $std->tpALCZFMCBS,
            true,
            "Tipo de aplicação da alíquota zero da CBS "
        );

        $this->dom->addChild(
            $gALCZFMCBS,
            "nProcSuframa",
            $std->nProcSuframa,
            false,
            "Número do processo na Suframa para o item comercializado"
        );

        $this->dom->addChild(
            $gALCZFMCBS,
            "pAliqEfetRegCBS",
            $std->pAliqEfetRegCBS,
            true,
            "Alíquota efetiva do tributo nos termos do regimento"
        );

        $this->dom->addChild(
            $gALCZFMCBS,
            "vTribRegCBS",
            $std->vTribRegCBS,
            true,
            "Valor do tributo devido conforme regimento"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $gCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gCBS")->item(0);

            if (!empty($gCBS)) {

                $this->dom->appChild($gCBS, $gALCZFMCBS, "Inclusão do node gALCZFMCBS");
            }
        }

        return $gALCZFMCBS;
    }

    /**
     * Create tag gTribRegular [UC01D]
     * @param stdClass $std
     * @return void
     */
    public function tagGTribRegular($std)
    {

        $possible = [
            'item',
            'CSTReg',
            'cClassTribReg',
            'pAliqEfetRegIBSUF',
            'vTribRegIBSUF',
            'pAliqEfetRegIBSMun',
            'vTribRegIBSMun',
            'pAliqEfetRegCBS',
            'vTribRegCBS'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gTribRegular = $this->dom->createElement("gTribRegular");

        $this->dom->addChild(
            $gTribRegular,
            "CSTReg",
            $std->CSTReg,
            true,
            "Código de Situação Tributária do IBS/CBS na Regularização"
        );

        $this->dom->addChild(
            $gTribRegular,
            "cClassTribReg",
            $std->cClassTribReg,
            true,
            "Informar qual seria o cClassTrib caso não cumprida a condição resolutória/suspensiva"
        );

        $this->dom->addChild(
            $gTribRegular,
            "pAliqEfetRegIBSUF",
            $std->pAliqEfetRegIBSUF,
            true,
            "Alíquota efetiva do IBS de competência das UF na regularização"
        );

        $this->dom->addChild(
            $gTribRegular,
            "vTribRegIBSUF",
            $std->vTribRegIBSUF,
            true,
            "Valor do IBS de competência das UF na regularização"
        );

        $this->dom->addChild(
            $gTribRegular,
            "pAliqEfetRegIBSMun",
            $std->pAliqEfetRegIBSMun,
            true,
            "Alíquota efetiva do IBS Municipal na regularização"
        );

        $this->dom->addChild(
            $gTribRegular,
            "vTribRegIBSMun",
            $std->vTribRegIBSMun,
            true,
            "Valor do IBS Municipal na regularização"
        );

        $this->dom->addChild(
            $gTribRegular,
            "pAliqEfetRegCBS",
            $std->pAliqEfetRegCBS,
            true,
            "Alíquota efetiva do CBS na regularização"
        );

        $this->dom->addChild(
            $gTribRegular,
            "vTribRegCBS",
            $std->vTribRegCBS,
            true,
            "Valor do CBS na regularização"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $gIBSCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gIBSCBS")->item(0);

            if (!empty($gIBSCBS)) {

                $this->dom->appChild($gIBSCBS, $gTribRegular, "Inclusão do node gTribRegular");
            }
        }

        return $gTribRegular;
    }

    /**
     * create tag gIBSCredPres [UC01E]
     * @param stdClass $std
     * @return void
     */
    public function tagGIBSCredPres($std)
    {

        $possible = [
            'item',
            'cCredPres',
            'pCredPres',
            'vCredPres',
            'vCredPresCondSus'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCredPres = $this->dom->createElement("gIBSCredPres");

        $this->dom->addChild(
            $gIBSCredPres,
            "cCredPres",
            $std->cCredPres,
            true,
            "Código da natureza do crédito presumido de IBS/CBS"
        );

        $this->dom->addChild(
            $gIBSCredPres,
            "pCredPres",
            $std->pCredPres,
            true,
            "Alíquota do crédito presumido de IBS/CBS"
        );

        $this->dom->addChild(
            $gIBSCredPres,
            "vCredPres",
            $std->vCredPres,
            true,
            "Valor do crédito presumido de IBS/CBS"
        );

        $this->dom->addChild(
            $gIBSCredPres,
            "vCredPresCondSus",
            $std->vCredPresCondSus,
            false,
            "Valor do crédito presumido de IBS/CBS relativo a operações com condição resolutória/suspensiva"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $gIBSCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gIBSCBS")->item(0);

            if (!empty($gIBSCBS)) {

                $this->dom->appChild($gIBSCBS, $gIBSCredPres, "Inclusão do node gIBSCredPres");
            }
        }

        return $gIBSCredPres;
    }

    /**
     * create tag gIBSCredPres [UC01E]
     * @param stdClass $std
     * @return void
     */
    public function tagGTransfCred($std)
    {

        $possible = [
            'item',
            'cCredPres',
            'pCredPres',
            'vCredPres',
            'vCredPresCondSus'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gCBSCredPres = $this->dom->createElement("gCBSCredPres");

        $this->dom->addChild(
            $gCBSCredPres,
            "cCredPres",
            $std->cCredPres,
            true,
            "Código da natureza do crédito presumido de IBS/CBS"
        );

        $this->dom->addChild(
            $gCBSCredPres,
            "pCredPres",
            $std->pCredPres,
            true,
            "Alíquota do crédito presumido de IBS/CBS"
        );

        $this->dom->addChild(
            $gCBSCredPres,
            "vCredPres",
            $std->vCredPres,
            true,
            "Valor do crédito presumido de IBS/CBS"
        );

        $this->dom->addChild(
            $gCBSCredPres,
            "vCredPresCondSus",
            $std->vCredPresCondSus,
            false,
            "Valor do crédito presumido de IBS/CBS relativo a operações com condição resolutória/suspensiva"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $gIBSCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gIBSCBS")->item(0);

            if (!empty($gIBSCBS)) {

                $this->dom->appChild($gIBSCBS, $gCBSCredPres, "Inclusão do node gCBSCredPres");
            }
        }

        return $gCBSCredPres;
    }

    /**
     * create tag gTribCompraGov [UC01G]
     * @param stdClass $std
     * @return void
     */
    public function tagGTribCompraGov($std)
    {

        $possible = [
            'item',
            'pAliqIBSUF',
            'vTribIBSUF',
            'pAliqIBSMun',
            'vTribIBSMun',
            'pAliqCBS',
            'vTribCBS'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gTribCompraGov = $this->dom->createElement("gTribCompraGov");

        $this->dom->addChild(
            $gTribCompraGov,
            "pAliqIBSUF",
            $std->pAliqIBSUF,
            true,
            "Alíquota do IBS de competência das UF na compra por órgão governamental"
        );

        $this->dom->addChild(
            $gTribCompraGov,
            "vTribIBSUF",
            $std->vTribIBSUF,
            true,
            "Valor do IBS de competência das UF na compra por órgão governamental"
        );

        $this->dom->addChild(
            $gTribCompraGov,
            "pAliqIBSMun",
            $std->pAliqIBSMun,
            true,
            "Alíquota do IBS Municipal na compra por órgão governamental"
        );

        $this->dom->addChild(
            $gTribCompraGov,
            "vTribIBSMun",
            $std->vTribIBSMun,
            true,
            "Valor do IBS Municipal na compra por órgão governamental"
        );

        $this->dom->addChild(
            $gTribCompraGov,
            "pAliqCBS",
            $std->pAliqCBS,
            true,
            "Alíquota do CBS na compra por órgão governamental"
        );

        $this->dom->addChild(
            $gTribCompraGov,
            "vTribCBS",
            $std->vTribCBS,
            true,
            "Valor do CBS na compra por órgão governamental"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $gIBSCBS = $this->aIBSCBS[$std->item]->getElementsByTagName("gIBSCBS")->item(0);

            if (!empty($gIBSCBS)) {

                $this->dom->appChild($gIBSCBS, $gTribCompraGov, "Inclusão do node gTribCompraGov");
            }
        }

        return $gTribCompraGov;
    }

    /**
     * Create tag gIBSCBS [UC02]
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gIBSCBSMono
     * @param stdClass $std
     * @return void
     */
    public function tagGIBSCBSMono($std)
    {

        $possible = [
            'item',
            'vTotIBSMonoItem',
            'vTotCBSMonoItem'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        if ($std->vTotIBSMonoItem !== null && $std->vTotIBSMonoItem !== '') {
            $node = $gIBSCBSMono->getElementsByTagName("vTotIBSMonoItem")->item(0);
            if ($node) {
                $node->nodeValue = $std->vTotIBSMonoItem;
            } else {
                $this->dom->addChild(
                    $gIBSCBSMono,
                    "vTotIBSMonoItem",
                    $std->vTotIBSMonoItem,
                    true,
                    "Valor total do IBS Mono tributado na operação"
                );
            }
        }

        if ($std->vTotCBSMonoItem !== null && $std->vTotCBSMonoItem !== '') {
            $node = $gIBSCBSMono->getElementsByTagName("vTotCBSMonoItem")->item(0);
            if ($node) {
                $node->nodeValue = $std->vTotCBSMonoItem;
            } else {
                $this->dom->addChild(
                    $gIBSCBSMono,
                    "vTotCBSMonoItem",
                    $std->vTotCBSMonoItem,
                    true,
                    "Valor total do CBS Mono tributado na operação"
                );
            }
        }

        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gIBSCBSMono;
    }

    /**
     * create tag gIBSCBS [UC021]
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gAjusteCompet
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGAjusteCompet($std)
    {

        $possible = [
            'item',
            'competApur',
            'vIBS',
            'vCBS'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gAjusteCompet = $this->dom->createElement("gAjusteCompet");

        $this->dom->addChild(
            $gAjusteCompet,
            "competApur",
            $std->competApur,
            true,
            "Competência de apuração do IBS/CBS (AAAA-MM)"
        );

        $this->dom->addChild(
            $gAjusteCompet,
            "vIBS",
            $std->vIBS,
            true,
            "Valor do IBS relativo à competência de apuração"
        );

        $this->dom->addChild(
            $gAjusteCompet,
            "vCBS",
            $std->vCBS,
            true,
            "Valor do CBS relativo à competência de apuração"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $this->dom->appChild($this->aIBSCBS[$std->item], $gAjusteCompet, "Inclusão do node gAjusteCompet");
        }

        return $gAjusteCompet;
    }

    /**
     * create tag gIBSCBS [UC022]
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gEstornoCred
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGEstornoCred($std)
    {

        $possible = [
            'item',
            'vIBSEstCred',
            'vCBSEstCred',
            'dPerda'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gEstornoCred = $this->dom->createElement("gEstornoCred");

        $this->dom->addChild(
            $gEstornoCred,
            "vIBSEstCred",
            $std->vIBSEstCred,
            true,
            "Valor do IBS estornado"
        );

        $this->dom->addChild(
            $gEstornoCred,
            "vCBSEstCred",
            $std->vCBSEstCred,
            true,
            "Valor da CBS a ser estornada"
        );

        $this->dom->addChild(
            $gEstornoCred,
            "dPerda",
            $std->dPerda,
            false,
            "Data (atual ou retroativa) da ocorrência do perecimento, perda, roubo ou furto (AAAA-MM-DD)"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $this->dom->appChild($this->aIBSCBS[$std->item], $gEstornoCred, "Inclusão do node gEstornoCred");
        }

        return $gEstornoCred;
    }

    /**
     * create tag gTribSN pai IBSCBS (NT 2026.005 / PL_010i_v1.02)
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gTribSN
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGTribSN($std)
    {
        $possible = [
            'item',
            'pIBSSN',
            'vIBSSN',
            'pCBSSN',
            'vCBSSN'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gTribSN = $this->dom->createElement("gTribSN");

        if (
            ($std->pIBSSN !== null && $std->pIBSSN !== '') ||
            ($std->vIBSSN !== null && $std->vIBSSN !== '')
        ) {
            $gIBSSN = $this->dom->createElement("gIBSSN");
            $this->dom->addChild(
                $gIBSSN,
                "pIBSSN",
                $std->pIBSSN,
                true,
                "Alíquota efetiva do IBS para os Optantes do Simples Nacional"
            );
            $this->dom->addChild(
                $gIBSSN,
                "vIBSSN",
                $std->vIBSSN,
                true,
                "Valor do IBS para os Optantes do Simples Nacional"
            );
            $this->dom->appChild($gTribSN, $gIBSSN, "Inclusão do node gIBSSN");
        }

        $gCBSSN = $this->dom->createElement("gCBSSN");
        $this->dom->addChild(
            $gCBSSN,
            "pCBSSN",
            $std->pCBSSN,
            true,
            "Alíquota efetiva da CBS para os Optantes do Simples Nacional"
        );
        $this->dom->addChild(
            $gCBSSN,
            "vCBSSN",
            $std->vCBSSN,
            true,
            "Valor da CBS para os Optantes do Simples Nacional"
        );
        $this->dom->appChild($gTribSN, $gCBSSN, "Inclusão do node gCBSSN");

        if (isset($this->aIBSCBS[$std->item])) {
            $ibscbs = $this->aIBSCBS[$std->item];
            $refNode = $ibscbs->getElementsByTagName("gEstornoCred")->item(0);
            if (empty($refNode)) {
                $refNode = $ibscbs->getElementsByTagName("gCredPresOper")->item(0);
            }
            if (empty($refNode)) {
                $refNode = $ibscbs->getElementsByTagName("gCredPresIBSZFM")->item(0);
            }
            if (!empty($refNode)) {
                $ibscbs->insertBefore($gTribSN, $refNode);
            } else {
                $this->dom->appChild($ibscbs, $gTribSN, "Inclusão do node gTribSN");
            }
        }

        return $gTribSN;
    }

    /**
     * create tag gIBSCBS [UC023]
     * tag NFe/infNFe/det[]/imposto/IBSCBS/gCredPresOper
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCredPresOper($std)
    {

        $possible = [
            'item',
            'vBCCredPres',
            'cCredPres',
            'xDecPag'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gCredPresOper = $this->dom->createElement("gCredPresOper");

        $this->dom->addChild(
            $gCredPresOper,
            "vBCCredPres",
            $std->vBCCredPres,
            true,
            "Valor da BC do crédito presumido"
        );

        $this->dom->addChild(
            $gCredPresOper,
            "cCredPres",
            $std->cCredPres,
            true,
            "Código da forma de apuração do crédito"
        );

        $this->dom->addChild(
            $gCredPresOper,
            "xDecPag",
            $std->xDecPag,
            false,
            "Declaração de Pagamento ao Fornecedor"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $this->dom->appChild($this->aIBSCBS[$std->item], $gCredPresOper, "Inclusão do node gCredPresOper");
        }

        return $gCredPresOper;
    }

    /**
     * Obtém ou cria o container gIBSCBSMono
     * @param int|string $item
     * @return \DOMElement|null
     */
    private function getOrCreateGIBSCBSMono($item)
    {
        if (!isset($this->aIBSCBS[$item])) {
            return null;
        }

        $gIBSCBSMono = $this->aIBSCBS[$item]->getElementsByTagName("gIBSCBSMono")->item(0);
        if (empty($gIBSCBSMono)) {
            $gIBSCBSMono = $this->dom->createElement("gIBSCBSMono");
            $this->dom->appChild($this->aIBSCBS[$item], $gIBSCBSMono, "Inclusão do node gIBSCBSMono");
        }

        return $gIBSCBSMono;
    }

    /**
     * Obtém ou cria o nó gIBSMonoAdRem
     * @param \DOMElement $gIBSCBSMono
     * @return \DOMElement
     */
    private function getOrCreateGIBSMonoAdRem($gIBSCBSMono)
    {
        $node = $gIBSCBSMono->getElementsByTagName("gIBSMonoAdRem")->item(0);
        if (empty($node)) {
            $node = $this->dom->createElement("gIBSMonoAdRem");
            $gIBSCBSMono->appendChild($node);
        }
        return $node;
    }

    /**
     * Obtém ou cria o nó gIBSMonoAdValorem
     * @param \DOMElement $gIBSCBSMono
     * @return \DOMElement
     */
    private function getOrCreateGIBSMonoAdValorem($gIBSCBSMono)
    {
        $node = $gIBSCBSMono->getElementsByTagName("gIBSMonoAdValorem")->item(0);
        if (empty($node)) {
            $node = $this->dom->createElement("gIBSMonoAdValorem");
            $gIBSCBSMono->appendChild($node);
        }
        return $node;
    }

    /**
     * Obtém ou cria o nó gCBSMonoAdRem
     * @param \DOMElement $gIBSCBSMono
     * @return \DOMElement
     */
    private function getOrCreateGCBSMonoAdRem($gIBSCBSMono)
    {
        $node = $gIBSCBSMono->getElementsByTagName("gCBSMonoAdRem")->item(0);
        if (empty($node)) {
            $node = $this->dom->createElement("gCBSMonoAdRem");
            $gIBSCBSMono->appendChild($node);
        }
        return $node;
    }

    /**
     * Obtém ou cria o nó gCBSMonoAdValorem
     * @param \DOMElement $gIBSCBSMono
     * @return \DOMElement
     */
    private function getOrCreateGCBSMonoAdValorem($gIBSCBSMono)
    {
        $node = $gIBSCBSMono->getElementsByTagName("gCBSMonoAdValorem")->item(0);
        if (empty($node)) {
            $node = $this->dom->createElement("gCBSMonoAdValorem");
            $gIBSCBSMono->appendChild($node);
        }
        return $node;
    }

    /**
     * Reordena nós filhos de acordo com lista de nomes
     * @param \DOMElement $parent
     * @param array $order
     */
    private function fixSubGroupOrder($parent, array $order)
    {
        $nodes = [];
        foreach ($order as $name) {
            foreach ($parent->childNodes as $child) {
                if ($child->nodeType === XML_ELEMENT_NODE && $child->nodeName === $name) {
                    $nodes[] = $child;
                    break;
                }
            }
        }
        foreach ($nodes as $node) {
            $parent->appendChild($node);
        }
    }

    /**
     * Garante a ordenação rigorosa exigida pelo XSD TMonofasia
     * @param \DOMElement $gIBSCBSMono
     */
    private function fixtagGIBSCBSMono($gIBSCBSMono)
    {
        if (empty($gIBSCBSMono)) {
            return;
        }

        // 1. Corrige ordenação interna dos grupos IBS
        $gIBSMonoAdRem = $gIBSCBSMono->getElementsByTagName("gIBSMonoAdRem")->item(0);
        if ($gIBSMonoAdRem) {
            $this->fixSubGroupOrder($gIBSMonoAdRem, ['gMonoPadrao', 'gMonoReten', 'gMonoRet', 'gpBioDiferenca']);
        }
        $gIBSMonoAdValorem = $gIBSCBSMono->getElementsByTagName("gIBSMonoAdValorem")->item(0);
        if ($gIBSMonoAdValorem) {
            $this->fixSubGroupOrder($gIBSMonoAdValorem, ['gMonoPadrao', 'gMonoReten', 'gMonoRet', 'gpBioDiferenca']);
        }

        // 2. Corrige ordenação interna dos grupos CBS
        $gCBSMonoAdRem = $gIBSCBSMono->getElementsByTagName("gCBSMonoAdRem")->item(0);
        if ($gCBSMonoAdRem) {
            $this->fixSubGroupOrder($gCBSMonoAdRem, ['gMonoPadrao', 'gMonoReten', 'gMonoRet', 'gpBioDiferenca']);
        }
        $gCBSMonoAdValorem = $gIBSCBSMono->getElementsByTagName("gCBSMonoAdValorem")->item(0);
        if ($gCBSMonoAdValorem) {
            $this->fixSubGroupOrder($gCBSMonoAdValorem, ['gMonoPadrao', 'gMonoReten', 'gMonoRet', 'gpBioDiferenca']);
        }

        // 3. Corrige ordenação dos filhos diretos de gIBSCBSMono:
        //    IBS (AdRem ou AdValorem) -> CBS (AdRem ou AdValorem) -> vTotIBSMonoItem -> vTotCBSMonoItem
        $monoOrder = [
            'gIBSMonoAdRem',
            'gIBSMonoAdValorem',
            'gCBSMonoAdRem',
            'gCBSMonoAdValorem',
            'vTotIBSMonoItem',
            'vTotCBSMonoItem'
        ];
        $this->fixSubGroupOrder($gIBSCBSMono, $monoOrder);
    }

    /* =========================================================================
     * IBS MONOFÁSICO AD REM
     * ========================================================================= */

    /**
     * Cria tag gMonoPadrao para IBS Ad Rem [UB86]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGIBSMonoAdRemPadrao($std)
    {
        $possible = [
            'item',
            'qBCMono',
            'adRemIBS',
            'vIBSMono'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gIBSMonoAdRem = $this->getOrCreateGIBSMonoAdRem($gIBSCBSMono);

        $gMonoPadrao = $this->dom->createElement("gMonoPadrao");

        $this->dom->addChild(
            $gMonoPadrao,
            "qBCMono",
            $std->qBCMono,
            true,
            "Quantidade tributada na monofasia (IBS Ad Rem)"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "adRemIBS",
            $std->adRemIBS,
            true,
            "Alíquota ad rem do IBS"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "vIBSMono",
            $std->vIBSMono,
            true,
            "Valor do IBS monofásico"
        );

        $this->dom->appChild($gIBSMonoAdRem, $gMonoPadrao, "Inclusão do node gMonoPadrao (IBS Ad Rem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoPadrao;
    }

    /**
     * Cria tag gMonoReten para IBS Ad Rem [UB87]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGIBSMonoAdRemReten($std)
    {
        $possible = [
            'item',
            'qBCMonoReten',
            'adRemIBSReten',
            'vIBSMonoReten'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gIBSMonoAdRem = $this->getOrCreateGIBSMonoAdRem($gIBSCBSMono);

        $gMonoReten = $this->dom->createElement("gMonoReten");

        $this->dom->addChild(
            $gMonoReten,
            "qBCMonoReten",
            $std->qBCMonoReten,
            true,
            "Quantidade tributada sujeita à retenção na monofasia (IBS Ad Rem)"
        );

        $this->dom->addChild(
            $gMonoReten,
            "adRemIBSReten",
            $std->adRemIBSReten,
            true,
            "Alíquota ad rem do IBS sujeito à retenção"
        );

        $this->dom->addChild(
            $gMonoReten,
            "vIBSMonoReten",
            $std->vIBSMonoReten,
            true,
            "Valor do IBS monofásico sujeito à retenção"
        );

        $this->dom->appChild($gIBSMonoAdRem, $gMonoReten, "Inclusão do node gMonoReten (IBS Ad Rem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoReten;
    }

    /**
     * Cria tag gMonoRet para IBS Ad Rem [UB88]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGIBSMonoAdRemRet($std)
    {
        $possible = [
            'item',
            'vIBSMonoRet'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gIBSMonoAdRem = $this->getOrCreateGIBSMonoAdRem($gIBSCBSMono);

        $gMonoRet = $this->dom->createElement("gMonoRet");

        $this->dom->addChild(
            $gMonoRet,
            "vIBSMonoRet",
            $std->vIBSMonoRet,
            true,
            "Valor do IBS retido anteriormente (IBS Ad Rem)"
        );

        $this->dom->appChild($gIBSMonoAdRem, $gMonoRet, "Inclusão do node gMonoRet (IBS Ad Rem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoRet;
    }

    /**
     * Cria tag gpBioDiferenca para IBS Ad Rem [UB89]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGIBSMonoAdRemBioDiferenca($std)
    {
        $possible = [
            'item',
            'qBCBioComb',
            'vIBSDiferenca'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gIBSMonoAdRem = $this->getOrCreateGIBSMonoAdRem($gIBSCBSMono);

        $gpBioDiferenca = $this->dom->createElement("gpBioDiferenca");

        $this->dom->addChild(
            $gpBioDiferenca,
            "qBCBioComb",
            $std->qBCBioComb,
            true,
            "Quantidade de Biocombustível (EAC) a recolher ou a ressarcir (IBS Ad Rem)"
        );

        $this->dom->addChild(
            $gpBioDiferenca,
            "vIBSDiferenca",
            $std->vIBSDiferenca,
            true,
            "Valor do IBS correspondente à diferença em relação ao pBioObrigatorio"
        );

        $this->dom->appChild($gIBSMonoAdRem, $gpBioDiferenca, "Inclusão do node gpBioDiferenca (IBS Ad Rem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gpBioDiferenca;
    }

    /* =========================================================================
     * IBS MONOFÁSICO AD VALOREM
     * ========================================================================= */

    /**
     * Cria tag gMonoPadrao para IBS Ad Valorem [UB91]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGIBSMonoAdValoremPadrao($std)
    {
        $possible = [
            'item',
            'vBCMono',
            'pAliqMonoUF',
            'vIBSMonoUF',
            'pAliqMonoMun',
            'vIBSMonoMun',
            'vIBSMono'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gIBSMonoAdValorem = $this->getOrCreateGIBSMonoAdValorem($gIBSCBSMono);

        $gMonoPadrao = $this->dom->createElement("gMonoPadrao");

        $this->dom->addChild(
            $gMonoPadrao,
            "vBCMono",
            $std->vBCMono,
            true,
            "Valor tributado na monofasia (IBS Ad Valorem)"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "pAliqMonoUF",
            $std->pAliqMonoUF,
            true,
            "Alíquota ad valorem do IBS Estadual"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "vIBSMonoUF",
            $std->vIBSMonoUF,
            true,
            "Valor do IBS monofásico Estadual"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "pAliqMonoMun",
            $std->pAliqMonoMun,
            true,
            "Alíquota ad valorem do IBS Municipal"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "vIBSMonoMun",
            $std->vIBSMonoMun,
            true,
            "Valor do IBS monofásico Municipal"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "vIBSMono",
            $std->vIBSMono,
            true,
            "Valor do IBS monofásico (soma Estadual + Municipal)"
        );

        $this->dom->appChild($gIBSMonoAdValorem, $gMonoPadrao, "Inclusão do node gMonoPadrao (IBS Ad Valorem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoPadrao;
    }

    /**
     * Cria tag gMonoReten para IBS Ad Valorem [UB92]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGIBSMonoAdValoremReten($std)
    {
        $possible = [
            'item',
            'vBCMonoReten',
            'pAliqMonoReten',
            'vIBSMonoReten'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gIBSMonoAdValorem = $this->getOrCreateGIBSMonoAdValorem($gIBSCBSMono);

        $gMonoReten = $this->dom->createElement("gMonoReten");

        $this->dom->addChild(
            $gMonoReten,
            "vBCMonoReten",
            $std->vBCMonoReten,
            true,
            "Valor tributado sujeito à retenção na monofasia (IBS Ad Valorem)"
        );

        $this->dom->addChild(
            $gMonoReten,
            "pAliqMonoReten",
            $std->pAliqMonoReten,
            true,
            "Alíquota ad valorem do IBS sujeito à retenção"
        );

        $this->dom->addChild(
            $gMonoReten,
            "vIBSMonoReten",
            $std->vIBSMonoReten,
            true,
            "Valor do IBS monofásico sujeito à retenção"
        );

        $this->dom->appChild($gIBSMonoAdValorem, $gMonoReten, "Inclusão do node gMonoReten (IBS Ad Valorem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoReten;
    }

    /**
     * Cria tag gMonoRet para IBS Ad Valorem [UB93]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGIBSMonoAdValoremRet($std)
    {
        $possible = [
            'item',
            'vIBSMonoRet'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gIBSMonoAdValorem = $this->getOrCreateGIBSMonoAdValorem($gIBSCBSMono);

        $gMonoRet = $this->dom->createElement("gMonoRet");

        $this->dom->addChild(
            $gMonoRet,
            "vIBSMonoRet",
            $std->vIBSMonoRet,
            true,
            "Valor do IBS retido anteriormente (IBS Ad Valorem)"
        );

        $this->dom->appChild($gIBSMonoAdValorem, $gMonoRet, "Inclusão do node gMonoRet (IBS Ad Valorem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoRet;
    }

    /**
     * Cria tag gpBioDiferenca para IBS Ad Valorem [UB94]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGIBSMonoAdValoremBioDiferenca($std)
    {
        $possible = [
            'item',
            'qBCBioComb',
            'vIBSDiferenca'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gIBSMonoAdValorem = $this->getOrCreateGIBSMonoAdValorem($gIBSCBSMono);

        $gpBioDiferenca = $this->dom->createElement("gpBioDiferenca");

        $this->dom->addChild(
            $gpBioDiferenca,
            "qBCBioComb",
            $std->qBCBioComb,
            true,
            "Quantidade de Biocombustível (EAC) a recolher ou a ressarcir (IBS Ad Valorem)"
        );

        $this->dom->addChild(
            $gpBioDiferenca,
            "vIBSDiferenca",
            $std->vIBSDiferenca,
            true,
            "Valor do IBS correspondente à diferença em relação ao pBioObrigatorio"
        );

        $this->dom->appChild($gIBSMonoAdValorem, $gpBioDiferenca, "Inclusão do node gpBioDiferenca (IBS Ad Valorem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gpBioDiferenca;
    }

    /* =========================================================================
     * CBS MONOFÁSICA AD REM
     * ========================================================================= */

    /**
     * Cria tag gMonoPadrao para CBS Ad Rem [UB96]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCBSMonoAdRemPadrao($std)
    {
        $possible = [
            'item',
            'qBCMono',
            'adRemCBS',
            'vCBSMono'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gCBSMonoAdRem = $this->getOrCreateGCBSMonoAdRem($gIBSCBSMono);

        $gMonoPadrao = $this->dom->createElement("gMonoPadrao");

        $this->dom->addChild(
            $gMonoPadrao,
            "qBCMono",
            $std->qBCMono,
            true,
            "Quantidade tributada na monofasia (CBS Ad Rem)"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "adRemCBS",
            $std->adRemCBS,
            true,
            "Alíquota ad rem da CBS"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "vCBSMono",
            $std->vCBSMono,
            true,
            "Valor da CBS monofásica"
        );

        $this->dom->appChild($gCBSMonoAdRem, $gMonoPadrao, "Inclusão do node gMonoPadrao (CBS Ad Rem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoPadrao;
    }

    /**
     * Cria tag gMonoReten para CBS Ad Rem [UB97]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCBSMonoAdRemReten($std)
    {
        $possible = [
            'item',
            'qBCMonoReten',
            'adRemCBSReten',
            'vCBSMonoReten'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gCBSMonoAdRem = $this->getOrCreateGCBSMonoAdRem($gIBSCBSMono);

        $gMonoReten = $this->dom->createElement("gMonoReten");

        $this->dom->addChild(
            $gMonoReten,
            "qBCMonoReten",
            $std->qBCMonoReten,
            true,
            "Quantidade tributada sujeita à retenção na monofasia (CBS Ad Rem)"
        );

        $this->dom->addChild(
            $gMonoReten,
            "adRemCBSReten",
            $std->adRemCBSReten,
            true,
            "Alíquota ad rem da CBS sujeita à retenção"
        );

        $this->dom->addChild(
            $gMonoReten,
            "vCBSMonoReten",
            $std->vCBSMonoReten,
            true,
            "Valor da CBS monofásica sujeita à retenção"
        );

        $this->dom->appChild($gCBSMonoAdRem, $gMonoReten, "Inclusão do node gMonoReten (CBS Ad Rem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoReten;
    }

    /**
     * Cria tag gMonoRet para CBS Ad Rem [UB98]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCBSMonoAdRemRet($std)
    {
        $possible = [
            'item',
            'vCBSMonoRet'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gCBSMonoAdRem = $this->getOrCreateGCBSMonoAdRem($gIBSCBSMono);

        $gMonoRet = $this->dom->createElement("gMonoRet");

        $this->dom->addChild(
            $gMonoRet,
            "vCBSMonoRet",
            $std->vCBSMonoRet,
            true,
            "Valor da CBS retida anteriormente (CBS Ad Rem)"
        );

        $this->dom->appChild($gCBSMonoAdRem, $gMonoRet, "Inclusão do node gMonoRet (CBS Ad Rem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoRet;
    }

    /**
     * Cria tag gpBioDiferenca para CBS Ad Rem [UB99]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCBSMonoAdRemBioDiferenca($std)
    {
        $possible = [
            'item',
            'qBCBioComb',
            'vCBSDiferenca'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gCBSMonoAdRem = $this->getOrCreateGCBSMonoAdRem($gIBSCBSMono);

        $gpBioDiferenca = $this->dom->createElement("gpBioDiferenca");

        $this->dom->addChild(
            $gpBioDiferenca,
            "qBCBioComb",
            $std->qBCBioComb,
            true,
            "Quantidade de Biocombustível (EAC) a recolher ou a ressarcir (CBS Ad Rem)"
        );

        $this->dom->addChild(
            $gpBioDiferenca,
            "vCBSDiferenca",
            $std->vCBSDiferenca,
            true,
            "Valor da CBS correspondente à diferença em relação ao pBioObrigatorio"
        );

        $this->dom->appChild($gCBSMonoAdRem, $gpBioDiferenca, "Inclusão do node gpBioDiferenca (CBS Ad Rem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gpBioDiferenca;
    }

    /* =========================================================================
     * CBS MONOFÁSICA AD VALOREM
     * ========================================================================= */

    /**
     * Cria tag gMonoPadrao para CBS Ad Valorem [UB101]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCBSMonoAdValoremPadrao($std)
    {
        $possible = [
            'item',
            'vBCMono',
            'pAliqMonoCBS',
            'vCBSMono'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gCBSMonoAdValorem = $this->getOrCreateGCBSMonoAdValorem($gIBSCBSMono);

        $gMonoPadrao = $this->dom->createElement("gMonoPadrao");

        $this->dom->addChild(
            $gMonoPadrao,
            "vBCMono",
            $std->vBCMono,
            true,
            "Valor tributado na monofasia (CBS Ad Valorem)"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "pAliqMonoCBS",
            $std->pAliqMonoCBS,
            true,
            "Alíquota ad valorem da CBS"
        );

        $this->dom->addChild(
            $gMonoPadrao,
            "vCBSMono",
            $std->vCBSMono,
            true,
            "Valor da CBS monofásica"
        );

        $this->dom->appChild($gCBSMonoAdValorem, $gMonoPadrao, "Inclusão do node gMonoPadrao (CBS Ad Valorem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoPadrao;
    }

    /**
     * Cria tag gMonoReten para CBS Ad Valorem [UB102]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCBSMonoAdValoremReten($std)
    {
        $possible = [
            'item',
            'vBCMonoReten',
            'pAliqMonoReten',
            'vCBSMonoReten'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gCBSMonoAdValorem = $this->getOrCreateGCBSMonoAdValorem($gIBSCBSMono);

        $gMonoReten = $this->dom->createElement("gMonoReten");

        $this->dom->addChild(
            $gMonoReten,
            "vBCMonoReten",
            $std->vBCMonoReten,
            true,
            "Valor tributado sujeito à retenção na monofasia (CBS Ad Valorem)"
        );

        $this->dom->addChild(
            $gMonoReten,
            "pAliqMonoReten",
            $std->pAliqMonoReten,
            true,
            "Alíquota ad valorem da CBS sujeito à retenção"
        );

        $this->dom->addChild(
            $gMonoReten,
            "vCBSMonoReten",
            $std->vCBSMonoReten,
            true,
            "Valor da CBS monofásica sujeita à retenção"
        );

        $this->dom->appChild($gCBSMonoAdValorem, $gMonoReten, "Inclusão do node gMonoReten (CBS Ad Valorem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoReten;
    }

    /**
     * Cria tag gMonoRet para CBS Ad Valorem [UB103]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCBSMonoAdValoremRet($std)
    {
        $possible = [
            'item',
            'vCBSMonoRet'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gCBSMonoAdValorem = $this->getOrCreateGCBSMonoAdValorem($gIBSCBSMono);

        $gMonoRet = $this->dom->createElement("gMonoRet");

        $this->dom->addChild(
            $gMonoRet,
            "vCBSMonoRet",
            $std->vCBSMonoRet,
            true,
            "Valor da CBS retida anteriormente (CBS Ad Valorem)"
        );

        $this->dom->appChild($gCBSMonoAdValorem, $gMonoRet, "Inclusão do node gMonoRet (CBS Ad Valorem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gMonoRet;
    }

    /**
     * Cria tag gpBioDiferenca para CBS Ad Valorem [UB104]
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagGCBSMonoAdValoremBioDiferenca($std)
    {
        $possible = [
            'item',
            'qBCBioComb',
            'vCBSDiferenca'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gIBSCBSMono = $this->getOrCreateGIBSCBSMono($std->item);
        if (!$gIBSCBSMono) {
            return null;
        }

        $gCBSMonoAdValorem = $this->getOrCreateGCBSMonoAdValorem($gIBSCBSMono);

        $gpBioDiferenca = $this->dom->createElement("gpBioDiferenca");

        $this->dom->addChild(
            $gpBioDiferenca,
            "qBCBioComb",
            $std->qBCBioComb,
            true,
            "Quantidade de Biocombustível (EAC) a recolher ou a ressarcir (CBS Ad Valorem)"
        );

        $this->dom->addChild(
            $gpBioDiferenca,
            "vCBSDiferenca",
            $std->vCBSDiferenca,
            true,
            "Valor da CBS correspondente à diferença em relação ao pBioObrigatorio"
        );

        $this->dom->appChild($gCBSMonoAdValorem, $gpBioDiferenca, "Inclusão do node gpBioDiferenca (CBS Ad Valorem)");
        $this->fixtagGIBSCBSMono($gIBSCBSMono);

        return $gpBioDiferenca;
    }

    /* =========================================================================
     * MÉTODOS LEGADOS (RETROCOMPATIBILIDADE)
     * ========================================================================= */

    /**
     * @deprecated Utilizar tagGIBSMonoAdRemPadrao, tagGCBSMonoAdRemPadrao ou versões AdValorem
     * @param stdClass $std
     * @return void
     */
    public function tagGMonoPadrao($std)
    {
        if (isset($std->adRemIBS) || isset($std->qBCMono) || isset($std->vIBSMono)) {
            $stdIBS = new \stdClass();
            $stdIBS->item = $std->item;
            $stdIBS->qBCMono = isset($std->qBCMono) ? $std->qBCMono : null;
            $stdIBS->adRemIBS = isset($std->adRemIBS) ? $std->adRemIBS : null;
            $stdIBS->vIBSMono = isset($std->vIBSMono) ? $std->vIBSMono : null;
            $this->tagGIBSMonoAdRemPadrao($stdIBS);
        }

        if (isset($std->adRemCBS) || isset($std->vCBSMono)) {
            $stdCBS = new \stdClass();
            $stdCBS->item = $std->item;
            $stdCBS->qBCMono = isset($std->qBCMono) ? $std->qBCMono : null;
            $stdCBS->adRemCBS = isset($std->adRemCBS) ? $std->adRemCBS : null;
            $stdCBS->vCBSMono = isset($std->vCBSMono) ? $std->vCBSMono : null;
            $this->tagGCBSMonoAdRemPadrao($stdCBS);
        }
    }

    /**
     * @deprecated Utilizar tagGIBSMonoAdRemReten, tagGCBSMonoAdRemReten ou versões AdValorem
     * @param stdClass $std
     * @return void
     */
    public function tagGMonoReten($std)
    {
        if (isset($std->adRemIBSReten) || isset($std->qBCMonoReten) || isset($std->vIBSMonoReten)) {
            $stdIBS = new \stdClass();
            $stdIBS->item = $std->item;
            $stdIBS->qBCMonoReten = isset($std->qBCMonoReten) ? $std->qBCMonoReten : null;
            $stdIBS->adRemIBSReten = isset($std->adRemIBSReten) ? $std->adRemIBSReten : null;
            $stdIBS->vIBSMonoReten = isset($std->vIBSMonoReten) ? $std->vIBSMonoReten : null;
            $this->tagGIBSMonoAdRemReten($stdIBS);
        }

        if (isset($std->adRemCBSReten) || isset($std->vCBSMonoReten)) {
            $stdCBS = new \stdClass();
            $stdCBS->item = $std->item;
            $stdCBS->qBCMonoReten = isset($std->qBCMonoReten) ? $std->qBCMonoReten : null;
            $stdCBS->adRemCBSReten = isset($std->adRemCBSReten) ? $std->adRemCBSReten : null;
            $stdCBS->vCBSMonoReten = isset($std->vCBSMonoReten) ? $std->vCBSMonoReten : null;
            $this->tagGCBSMonoAdRemReten($stdCBS);
        }
    }

    /**
     * @deprecated Utilizar tagGIBSMonoAdRemRet, tagGCBSMonoAdRemRet ou versões AdValorem
     * @param stdClass $std
     * @return void
     */
    public function tagGMonoRet($std)
    {
        if (isset($std->vIBSMonoRet)) {
            $stdIBS = new \stdClass();
            $stdIBS->item = $std->item;
            $stdIBS->vIBSMonoRet = $std->vIBSMonoRet;
            $this->tagGIBSMonoAdRemRet($stdIBS);
        }

        if (isset($std->vCBSMonoRet)) {
            $stdCBS = new \stdClass();
            $stdCBS->item = $std->item;
            $stdCBS->vCBSMonoRet = $std->vCBSMonoRet;
            $this->tagGCBSMonoAdRemRet($stdCBS);
        }
    }

    /**
     * @deprecated Grupo gMonoDif extinto na NT 2025.002-RTC v1.50/v1.52
     * @param stdClass $std
     * @return void
     */
    public function tagGMonoDif($std)
    {
        // No-op para manter compatibilidade com códigos legados
    }

    /**
     * create tag gTransfCred[UC03]
     * UC03||vIBS|vCBS
     */
    public function tagGTransfCredUC03($std)
    {

        $possible = [
            'item',
            'competApur',
            'vIBS',
            'vCBS'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gTransfCred = $this->dom->createElement("gTransfCred");

        $this->dom->addChild(
            $gTransfCred,
            "competApur",
            $std->competApur,
            true,
            "Ano e mês referência do período de apuração (AAAA-MM)"
        );

        $this->dom->addChild(
            $gTransfCred,
            "vIBS",
            $std->vIBS,
            true,
            "Valor do IBS a ser transferido como crédito"
        );

        $this->dom->addChild(
            $gTransfCred,
            "vCBS",
            $std->vCBS,
            true,
            "Valor do CBS a ser transferido como crédito"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $this->dom->appChild($this->aIBSCBS[$std->item], $gTransfCred, "Inclusão do node gTransfCred");
        }

        return $gTransfCred;
    }

    /**
     * create tag gCredPresIBSZFM[UC04]
     * UC04|pCredPresZFM|vCredPresZFM
     */
    public function tagGCredPresIBSZFM($std)
    {

        $possible = [
            'item',
            'pCredPresZFM',
            'vCredPresZFM'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $gCredPresIBSZFM = $this->dom->createElement("gCredPresIBSZFM");

        $this->dom->addChild(
            $gCredPresIBSZFM,
            "pCredPresZFM",
            $std->pCredPresZFM,
            true,
            "Alíquota do crédito presumido de IBS/CBS na ZFM"
        );

        $this->dom->addChild(
            $gCredPresIBSZFM,
            "vCredPresZFM",
            $std->vCredPresZFM,
            true,
            "Valor do crédito presumido de IBS/CBS na ZFM"
        );

        if (isset($this->aIBSCBS[$std->item])) {

            $this->dom->appChild($this->aIBSCBS[$std->item], $gCredPresIBSZFM, "Inclusão do node gCredPresIBSZFM");
        }

        return $gCredPresIBSZFM;
    }

    /**
     * Create tag DFeReferenciado[VC]
     * VC|chaveAcesso|nItem|indRefPerda|
     */
    public function tagDFeReferenciado($std)
    {

        $possible = [
            'item',
            'chaveAcesso',
            'nItem',
            'indRefPerda'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $DFeReferenciado = $this->dom->createElement("DFeReferenciado");

        $this->dom->addChild(
            $DFeReferenciado,
            "chaveAcesso",
            $std->chaveAcesso,
            true,
            "Chave de Acesso do DFe referenciado"
        );

        $this->dom->addChild(
            $DFeReferenciado,
            "nItem",
            $std->nItem,
            false,
            "Número do item do documento referenciado. Corresponde ao atributo nItem do elemento det do documento original."
        );

        $this->dom->addChild(
            $DFeReferenciado,
            "indRefPerda",
            $std->indRefPerda,
            false,
            "Indicador do tributo a ser estornado do DF-e referenciado"
        );

        $this->aDFeReferenciado[$std->item][] = $DFeReferenciado;

        return $DFeReferenciado;
    }

    /**
     * Create tag identProd [LC01] pai prod
     * tag NFe/infNFe/det[]/prod/identProd
     * @param stdClass $std
     * @return \DOMElement
     */
    public function tagidentProd(stdClass $std)
    {
        $possible = [
            'item',
            'tpIdentProd',
            'cIdentProd',
            'indAutomotor'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'LC01 <identProd> - ';
        $identProd = $this->dom->createElement("identProd");

        $this->dom->addChild(
            $identProd,
            "tpIdentProd",
            $std->tpIdentProd,
            false,
            $identificador . "[item $std->item] Tipo da Identificação do Produto"
        );

        if (is_array($std->cIdentProd)) {
            foreach ($std->cIdentProd as $codigo) {
                $this->dom->addChild(
                    $identProd,
                    "cIdentProd",
                    $codigo,
                    false,
                    $identificador . "[item $std->item] Código de Identificação do Produto"
                );
            }
        } else {
            $this->dom->addChild(
                $identProd,
                "cIdentProd",
                $std->cIdentProd,
                false,
                $identificador . "[item $std->item] Código de Identificação do Produto"
            );
        }

        if ($std->indAutomotor !== null && $std->indAutomotor !== '') {
            $this->dom->addChild(
                $identProd,
                "indAutomotor",
                $std->indAutomotor,
                true,
                $identificador . "[item $std->item] Identificador de Veículo Automotor"
            );
        }

        $this->aIdentProd[$std->item] = $identProd;

        return $identProd;
    }

    /**
     * Create tag gPagAntecipado [VD01] pai det (NT 2025.002 v1.60+)
     * tag NFe/infNFe/det[]/gPagAntecipado/gRefNFe[]/refNFe
     * @param stdClass $std
     * @return \DOMElement|null
     */
    public function tagPagAntecipadoItem(stdClass $std)
    {
        $possible = [
            'item',
            'refNFe'
        ];

        $std = $this->equilizeParameters($std, $possible);

        $identificador = 'VD01 <gPagAntecipado> - ';
        if (empty($std->refNFe)) {
            return null;
        }

        if (!isset($this->aPagAntecipado[$std->item])) {
            $this->aPagAntecipado[$std->item] = $this->dom->createElement("gPagAntecipado");
        }

        $gPagAntecipado = $this->aPagAntecipado[$std->item];
        $chaves = is_array($std->refNFe) ? $std->refNFe : [$std->refNFe];

        foreach ($chaves as $chave) {
            if ($chave === null || $chave === '') {
                continue;
            }
            $gRefNFe = $this->dom->createElement("gRefNFe");
            $this->dom->addChild(
                $gRefNFe,
                "refNFe",
                $chave,
                true,
                $identificador . "[item $std->item] Chave de acesso da NF-e de antecipação de pagamento"
            );
            $this->dom->appChild($gPagAntecipado, $gRefNFe, "Inclusão do node gRefNFe");
        }

        return $gPagAntecipado;
    }

    /**
     * Grupo COFINS Outras Operações S05 pai S01
     * tag NFe/infNFe/det[]/imposto/COFINS/COFINSoutr (opcional)
     * Função chamada pelo método [ tagCOFINS ]
     * @param stdClass $std
     * @return DOMElement
     */
    protected function buildCOFINSoutr(stdClass $std)
    {
        $confinsoutr = $this->dom->createElement('COFINSOutr');
        $this->dom->addChild(
            $confinsoutr,
            "CST",
            $std->CST,
            true,
            "Código de Situação Tributária da COFINS"
        );
        $this->dom->addChild(
            $confinsoutr,
            "vBC",
            $std->vBC,
            ($std->vBC !== null) ? true : false,
            "Valor da Base de Cálculo da COFINS"
        );
        $this->dom->addChild(
            $confinsoutr,
            "pCOFINS",
            $std->pCOFINS,
            ($std->pCOFINS !== null) ? true : false,
            "Alíquota da COFINS (em percentual)"
        );
        $this->dom->addChild(
            $confinsoutr,
            "qBCProd",
            $std->qBCProd,
            ($std->qBCProd !== null) ? true : false,
            "Quantidade Vendida"
        );
        $this->dom->addChild(
            $confinsoutr,
            "vAliqProd",
            $std->vAliqProd,
            ($std->vAliqProd !== null) ? true : false,
            "Alíquota da COFINS (em reais)"
        );
        $this->dom->addChild(
            $confinsoutr,
            "vCOFINS",
            $std->vCOFINS,
            true,
            "Valor da COFINS"
        );
        return $confinsoutr;
    }

    /**
     * Insere dentro da tag det os produtos
     * tag NFe/infNFe/det[]
     * @return array|string
     */
    protected function buildDet()
    {
        if (empty($this->aProd)) {
            return '';
        }
        //insere NVE
        foreach ($this->aNVE as $nItem => $nve) {
            $prod = $this->aProd[$nItem];
            foreach ($nve as $child) {
                $node = $prod->getElementsByTagName("cBenef")->item(0);
                if (empty($node)) {
                    $node = $prod->getElementsByTagName("EXTIPI")->item(0);
                    if (empty($node)) {
                        $node = $prod->getElementsByTagName("CFOP")->item(0);
                    }
                }
                $prod->insertBefore($child, $node);
            }
        }
        //insere CEST
        foreach ($this->aCest as $nItem => $cest) {
            $prod = $this->aProd[$nItem];
            /** @var \DOMElement $child */
            foreach ($cest as $child) {
                $node = $prod->getElementsByTagName("cBenef")->item(0);
                if (empty($node)) {
                    $node = $prod->getElementsByTagName("EXTIPI")->item(0);
                    if (empty($node)) {
                        $node = $prod->getElementsByTagName("CFOP")->item(0);
                    }
                }
                $cchild = $child->getElementsByTagName("CEST")->item(0);
                $prod->insertBefore($cchild, $node);
                $cchild = $child->getElementsByTagName("indEscala")->item(0);
                if (!empty($cchild)) {
                    $prod->insertBefore($cchild, $node);
                }
                $cchild = $child->getElementsByTagName("CNPJFab")->item(0);
                if (!empty($cchild)) {
                    $prod->insertBefore($cchild, $node);
                    $this->aProd[$nItem] = $prod;
                }
            }
        }
        //insere DI
        foreach ($this->aDI as $nItem => $aDI) {
            $prod = $this->aProd[$nItem];
            foreach ($aDI as $child) {
                $node = $prod->getElementsByTagName("xPed")->item(0);
                if (!empty($node)) {
                    $prod->insertBefore($child, $node);
                } else {
                    $node = $prod->getElementsByTagName("nItemPed")->item(0);
                    if (!empty($node)) {
                        $prod->insertBefore($child, $node);
                    } else {

                        $node = $prod->getElementsByTagName("nItemPed")->item(0);

                        if (!empty($node)) {
                            $prod->insertBefore($child, $node);
                        } else {

                            $node = $prod->getElementsByTagName("nFCI")->item(0);

                            if (!empty($node)) {
                                $prod->insertBefore($child, $node);
                            } else {
                                $this->dom->appChild($prod, $child, "Inclusão do node DI");
                            }
                        }
                    }
                }
            }
            $this->aProd[$nItem] = $prod;
        }
        //insere detExport
        foreach ($this->aDetExport as $nItem => $detexport) {
            $prod = $this->aProd[$nItem];
            foreach ($detexport as $child) {
                $node = $prod->getElementsByTagName("xPed")->item(0);
                if (!empty($node)) {
                    $prod->insertBefore($child, $node);
                } else {
                    $this->dom->appChild($prod, $child, "Inclusão do node DetExport");
                }
            }

            $this->aProd[$nItem] = $prod;
        }
        //insere Rastro
        foreach ($this->aRastro as $nItem => $rastros) {

            $prod = $this->aProd[$nItem];

            foreach ($rastros as $rastro) {

                $this->dom->appChild($prod, $rastro, "Inclusão do node Rastro");

                $this->aProd[$nItem] = $prod;
            }
        }

        foreach ($this->aInfProdNFF as $nItem => $child) {

            $prod = $this->aProd[$nItem];

            $this->dom->appChild($prod, $child, "Inclusão do node infProdNFF");

            $this->aProd[$nItem] = $prod;
        }

        //insere infProdEmb
        foreach ($this->aInfProdEmb as $nItem => $child) {

            $prod = $this->aProd[$nItem];

            $this->dom->appChild($prod, $child, "Inclusão do node infProdEmb");

            $this->aProd[$nItem] = $prod;
        }

        //insere veiculo
        foreach ($this->aVeicProd as $nItem => $child) {
            $prod = $this->aProd[$nItem];
            $this->dom->appChild($prod, $child, "Inclusão do node veiculo");
            $this->aProd[$nItem] = $prod;
        }
        //insere medicamentos
        foreach ($this->aMed as $nItem => $child) {
            $prod = $this->aProd[$nItem];
            $this->dom->appChild($prod, $child, "Inclusão do node medicamento");
            $this->aProd[$nItem] = $prod;
        }
        //insere armas
        foreach ($this->aArma as $nItem => $arma) {
            $prod = $this->aProd[$nItem];
            foreach ($arma as $child) {
                $node = $prod->getElementsByTagName("imposto")->item(0);
                if (!empty($node)) {
                    $prod->insertBefore($child, $node);
                } else {
                    $this->dom->appChild($prod, $child, "Inclusão do node arma");
                }
            }
            $this->aProd[$nItem] = $prod;
        }
        //insere combustivel
        foreach ($this->aComb as $nItem => $child) {
            $prod = $this->aProd[$nItem];
            if (!empty($this->aEncerrante)) {
                $encerrante = $this->aEncerrante[$nItem];

                $node = $child->getElementsByTagName("CIDE")->item(0);

                if (!$node) {

                    $node = $child->getElementsByTagName("UFCons")->item(0);
                }

                if (!empty($encerrante)) {

                    if (!empty($node)) {

                        $prod->insertBefore($node, $encerrante);
                    } else {

                        $this->dom->appChild($child, $encerrante, "inclusão do node encerrante na tag comb");
                    }
                }
            }

            //incluso NT 2023.001-1.10 /1.20
            if (!empty($this->aOrigComb[$nItem])) {
                foreach ($this->aOrigComb[$nItem] as $origcomb) {
                    $this->dom->appChild($child, $origcomb, "inclusão do node origComb na tag comb");
                }
            }

            $this->dom->appChild($prod, $child, "Inclusão do node combustivel");
            $this->aProd[$nItem] = $prod;
        }
        //insere RECOPI
        foreach ($this->aRECOPI as $nItem => $child) {
            $prod = $this->aProd[$nItem];
            $this->dom->appChild($prod, $child, "Inclusão do node RECOPI");
            $this->aProd[$nItem] = $prod;
        }
        //insere identProd
        foreach ($this->aIdentProd as $nItem => $child) {
            $prod = $this->aProd[$nItem];
            $this->dom->appChild($prod, $child, "Inclusão do node identProd");
            $this->aProd[$nItem] = $prod;
        }
        //montagem da tag imposto[]
        $this->buildImp();
        //montagem da tag det[]
        foreach ($this->aProd as $nItem => $prod) {
            $det = $this->dom->createElement("det");
            $det->setAttribute("nItem", $nItem);
            $det->appendChild($prod);
            //insere imposto
            if (!empty($this->aImposto[$nItem])) {
                $child = $this->aImposto[$nItem];
                $this->dom->appChild($det, $child, "Inclusão do node imposto");
            }
            //insere impostoDevol
            if (!empty($this->aImpostoDevol[$nItem])) {
                $child = $this->aImpostoDevol[$nItem];
                $this->dom->appChild($det, $child, "Inclusão do node impostoDevol");
            }
            //insere infAdProd
            if (!empty($this->aInfAdProd[$nItem])) {
                $child = $this->aInfAdProd[$nItem];
                $this->dom->appChild($det, $child, "Inclusão do node infAdProd");
            }
            //insere vItem
            if (!empty($this->aVItem[$nItem])) {
                $child = $this->aVItem[$nItem];
                $this->dom->appChild($det, $child, "Inclusão do node vItem");
            }
            //insere DFeReferenciado (0-99 ocorrências)
            if (!empty($this->aDFeReferenciado[$nItem])) {
                foreach ($this->aDFeReferenciado[$nItem] as $child) {
                    $this->dom->appChild($det, $child, "Inclusão do node DFeReferenciado");
                }
            }
            //insere gPagAntecipado do item (VD01)
            if (!empty($this->aPagAntecipado[$nItem])) {
                $child = $this->aPagAntecipado[$nItem];
                $this->dom->appChild($det, $child, "Inclusão do node gPagAntecipado");
            }
            $this->aDet[] = $det;
            $det = null;
        }
        return $this->aProd;
    }


    /**
     * Insere a tag pag, os detalhamentos dos pagamentos e cartoes
     * NOTA: Ajustado para NT2016_002_v1.30
     * Somente para modelo 65
     * tag NFe/infNFe/pag/
     * tag NFe/infNFe/pag/detPag[]
     * tag NFe/infNFe/pag/detPag[]/Card
     */
    protected function buildTagPag()
    {
        if ($this->mod == '55' && $this->version == '3.10') {
            return;
        }
        if (count($this->aPag) > 0) {
            foreach ($this->aPag as $pag) {
                $this->dom->appChild($this->infNFe, $pag, 'Falta tag "infNFe"');
            }
        }
    }

    /**
     * Grupo Totais da NF-e W01 pai A01
     * tag NFe/infNFe/total
     */
    protected function buildTotal()
    {
        if (empty($this->total)) {
            $this->total = $this->dom->createElement("total");
        }

        $this->stdTot->vNF = $this->stdTot->vProd
            - $this->stdTot->vDesc
            + $this->stdTot->vST
            + $this->stdTot->vFrete
            + $this->stdTot->vSeg
            + $this->stdTot->vOutro
            + $this->stdTot->vII
            + $this->stdTot->vIPI
            + $this->stdTot->vIPIDevol;

        //round all values
        $this->stdTot->vBC = round($this->stdTot->vBC, 2);
        $this->stdTot->vICMS = round($this->stdTot->vICMS, 2);
        $this->stdTot->vICMSDeson = round($this->stdTot->vICMSDeson, 2);
        $this->stdTot->vFCP = round($this->stdTot->vFCP, 2);
        $this->stdTot->vFCPUFDest = round($this->stdTot->vFCPUFDest, 2);
        $this->stdTot->vICMSUFDest = round($this->stdTot->vICMSUFDest, 2);
        $this->stdTot->vICMSUFRemet = round($this->stdTot->vICMSUFRemet, 2);
        $this->stdTot->vBCST = round($this->stdTot->vBCST, 2);
        $this->stdTot->vST = round($this->stdTot->vST, 2);
        $this->stdTot->vFCPST = round($this->stdTot->vFCPST, 2);
        $this->stdTot->vFCPSTRet = round($this->stdTot->vFCPSTRet, 2);
        $this->stdTot->vProd = round($this->stdTot->vProd, 2);
        $this->stdTot->vProdLiqTot = round($this->stdTot->vProdLiqTot, 2);
        $this->stdTot->vFrete = round($this->stdTot->vFrete, 2);
        $this->stdTot->vSeg = round($this->stdTot->vSeg, 2);
        $this->stdTot->vDesc = round($this->stdTot->vDesc, 2);
        $this->stdTot->vII = round($this->stdTot->vII, 2);
        $this->stdTot->vIPI = round($this->stdTot->vIPI, 2);
        $this->stdTot->vIPIDevol = round($this->stdTot->vIPIDevol, 2);
        $this->stdTot->vPIS = round($this->stdTot->vPIS, 2);
        $this->stdTot->vCOFINS = round($this->stdTot->vCOFINS, 2);
        $this->stdTot->vOutro = round($this->stdTot->vOutro, 2);
        $this->stdTot->vNF = round($this->stdTot->vNF, 2);
        $this->stdTot->vTotTrib = round($this->stdTot->vTotTrib, 2);
    }


    /**
     * Grupo Cobrança Y01 pai A01
     * tag NFe/infNFe/cobr (opcional)
     * Depende de fat
     */
    protected function buildCobr()
    {
        if (empty($this->cobr)) {
            $this->cobr = $this->dom->createElement("cobr");
        }
    }

    /**
     * Grupo de Informações Adicionais Z01 pai A01
     * tag NFe/infNFe/infAdic (opcional)
     * Função chamada pelos metodos
     * [taginfAdic] [tagobsCont] [tagobsFisco] [tagprocRef]
     * @return DOMElement
     */
    protected function buildInfAdic()
    {
        if (empty($this->infAdic)) {
            $this->infAdic = $this->dom->createElement("infAdic");
        }
        return $this->infAdic;
    }

    /**
     * Remonta a chave da NFe de 44 digitos com base em seus dados
     * já contidos na NFE.
     * Isso é útil no caso da chave informada estar errada
     * se a chave estiver errada a mesma é substituida
     * @param Dom $dom
     * @return void
     */
    protected function checkNFeKey(Dom $dom)
    {
        $infNFe = $dom->getElementsByTagName("infNFe")->item(0);
        $ide = $dom->getElementsByTagName("ide")->item(0);
        $emit = $dom->getElementsByTagName("emit")->item(0);
        $cUF = $ide->getElementsByTagName('cUF')->item(0)->nodeValue;
        $dhEmi = $ide->getElementsByTagName('dhEmi')->item(0)->nodeValue;
        if (!empty($emit->getElementsByTagName('CNPJ')->item(0)->nodeValue)) {
            $doc = $emit->getElementsByTagName('CNPJ')->item(0)->nodeValue;
        } else {
            $doc = $emit->getElementsByTagName('CPF')->item(0)->nodeValue;
        }
        $mod = $ide->getElementsByTagName('mod')->item(0)->nodeValue;
        $serie = $ide->getElementsByTagName('serie')->item(0)->nodeValue;
        $nNF = $ide->getElementsByTagName('nNF')->item(0)->nodeValue;
        $tpEmis = $ide->getElementsByTagName('tpEmis')->item(0)->nodeValue;
        $cNF = $ide->getElementsByTagName('cNF')->item(0)->nodeValue;
        $chave = str_replace('NFe', '', $infNFe->getAttribute("Id"));
        $dt = new DateTime($dhEmi);
        $infRespTec = $dom->getElementsByTagName("infRespTec")->item(0);
        $chaveMontada = Keys::build(
            $cUF,
            $dt->format('y'),
            $dt->format('m'),
            $doc,
            $mod,
            $serie,
            $nNF,
            $tpEmis,
            $cNF
        );
        //caso a chave contida na NFe esteja errada
        //substituir a chave
        if ($chaveMontada != $chave) {
            //throw new RuntimeException("A chave informada é diferente da chave
            //montada com os dados [correto: $chaveMontada].");
            $ide->getElementsByTagName('cDV')->item(0)->nodeValue = substr($chaveMontada, -1);
            $infNFe = $dom->getElementsByTagName("infNFe")->item(0);
            $infNFe->setAttribute("Id", "NFe" . $chaveMontada);
            $this->chNFe = $chaveMontada;
            //trocar também o hash se o CSRT for passado
            if (!empty($this->csrt)) {
                $hashCSRT = $this->hashCSRT($this->csrt);
                $infRespTec->getElementsByTagName("hashCSRT")
                    ->item(0)->nodeValue = $hashCSRT;
            }
        }
    }

    /**
     * Includes missing or unsupported properties in stdClass
     * @param stdClass $std
     * @param array $possible
     * @return stdClass
     */
    protected function equilizeParameters(stdClass $std, $possible)
    {
        $arr = get_object_vars($std);
        foreach ($possible as $key) {
            if (!array_key_exists($key, $arr)) {
                $std->$key = null;
            }
        }
        return $std;
    }

    private function transformMoney($number, $decimal, $dec_point, $thousands_sep)
    {

        if (is_numeric($number)) {
            return number_format($number, $decimal, $dec_point, $thousands_sep);
        }

        return $number;
    }

    /**
     * Calcula hash sha1 retornando Base64Binary
     * @param string $CSRT
     * @return string
     */
    protected function hashCSRT($CSRT)
    {
        $comb = $CSRT . $this->chNFe;
        return base64_encode(sha1($comb, true));
    }

    /**
     * Formatação numerica condicional
     * @param string|float|int|null $value
     */
    protected function conditionalNumberFormatting($value = null, int $decimal = 2): ?string
    {
        if (is_numeric($value)) {
            return number_format($value, $decimal, '.', '');
        }

        return null;
    }
}
