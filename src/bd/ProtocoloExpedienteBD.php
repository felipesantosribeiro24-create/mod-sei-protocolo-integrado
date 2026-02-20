<?php

require_once DIR_SEI_WEB.'/SEI.php';

class ProtocoloExpedienteBD extends InfraBD {

    public function __construct(InfraIBanco $objInfraIBanco) {
        parent::__construct($objInfraIBanco);
    }

    public function listarPorFiltros(ProtocoloExpedienteDTO $objDTO) {
        $strSql = 'SELECT * FROM md_pi_expediente WHERE 1=1 ';

        if ($objDTO->isSetStrNumeroProtocolo()) {
            $strSql .= ' AND numero_protocolo = '.$this->getObjInfraIBanco()->formatarTexto($objDTO->getStrNumeroProtocolo());
        }

        if ($objDTO->isSetStrStatus()) {
            $strSql .= ' AND status = '.$this->getObjInfraIBanco()->formatarTexto($objDTO->getStrStatus());
        }

        if ($objDTO->isSetStrUnidadeAtual()) {
            $strSql .= ' AND unidade_atual = '.$this->getObjInfraIBanco()->formatarTexto($objDTO->getStrUnidadeAtual());
        }

        $strSql .= ' ORDER BY dth_cadastro DESC';

        return $this->getObjInfraIBanco()->consultarSql($strSql);
    }
}
