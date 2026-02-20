<?php

require_once DIR_SEI_WEB.'/SEI.php';

class ProtocoloExpedienteRN extends InfraRN {

    protected function inicializarObjInfraIBanco() {
        return BancoSEI::getInstance();
    }

    protected function cadastrarControlado(ProtocoloExpedienteDTO $objDTO) {
        $objInfraException = new InfraException();

        if (!$objDTO->isSetStrTipoExpediente() || trim($objDTO->getStrTipoExpediente()) == '') {
            $objInfraException->adicionarValidacao('Tipo de expediente é obrigatório.');
        }

        if (!$objDTO->isSetStrAssunto() || trim($objDTO->getStrAssunto()) == '') {
            $objInfraException->adicionarValidacao('Assunto é obrigatório.');
        }

        if (!$objDTO->isSetStrNomeInteressado() || trim($objDTO->getStrNomeInteressado()) == '') {
            $objInfraException->adicionarValidacao('Nome do interessado é obrigatório.');
        }

        if (!$objDTO->isSetStrUnidadeOrigem() || trim($objDTO->getStrUnidadeOrigem()) == '') {
            $objInfraException->adicionarValidacao('Unidade de origem é obrigatória.');
        }

        $objInfraException->lancarValidacoes();

        $strNumeroProtocolo = $this->gerarNumeroProtocolo();

        $objDTO->setStrNumeroProtocolo($strNumeroProtocolo);
        $objDTO->setStrUnidadeAtual($objDTO->getStrUnidadeOrigem());
        $objDTO->setStrStatus('ABERTO');
        $objDTO->setDthCadastro(InfraData::getStrDataHoraAtual());
        $objDTO->setDthAtualizacao(InfraData::getStrDataHoraAtual());

        $objBD = new ProtocoloExpedienteBD($this->getObjInfraIBanco());
        return $objBD->cadastrar($objDTO);
    }

    protected function alterarControlado(ProtocoloExpedienteDTO $objDTO) {
        $objDTO->setDthAtualizacao(InfraData::getStrDataHoraAtual());

        $objBD = new ProtocoloExpedienteBD($this->getObjInfraIBanco());
        $objBD->alterar($objDTO);
    }

    protected function listarConectado(ProtocoloExpedienteDTO $objDTO) {
        $objBD = new ProtocoloExpedienteBD($this->getObjInfraIBanco());
        return $objBD->listarPorFiltros($objDTO);
    }

    public function tramitarExpediente($numIdProtocoloExpediente, $strUnidadeDestino, $strObservacao = null) {
        $objProtocoloDTO = new ProtocoloExpedienteDTO();
        $objProtocoloDTO->setNumIdProtocoloExpediente($numIdProtocoloExpediente);
        $objProtocoloDTO->retNumIdProtocoloExpediente();
        $objProtocoloDTO->retStrUnidadeAtual();
        $objProtocoloDTO->retStrStatus();

        $objAtual = $this->consultar($objProtocoloDTO);
        if ($objAtual == null) {
            throw new InfraException('Expediente não encontrado para tramitação.');
        }

        if ($objAtual->getStrStatus() == 'ARQUIVADO') {
            throw new InfraException('Expediente arquivado não pode ser tramitado.');
        }

        $objTramitacaoDTO = new TramitacaoExpedienteDTO();
        $objTramitacaoDTO->setNumIdProtocoloExpediente($numIdProtocoloExpediente);
        $objTramitacaoDTO->setStrUnidadeOrigem($objAtual->getStrUnidadeAtual());
        $objTramitacaoDTO->setStrUnidadeDestino($strUnidadeDestino);
        $objTramitacaoDTO->setStrObservacao($strObservacao);
        $objTramitacaoDTO->setDthDataTramitacao(InfraData::getStrDataHoraAtual());

        $objTramitacaoBD = new InfraBD($this->getObjInfraIBanco());
        $objTramitacaoBD->cadastrar($objTramitacaoDTO);

        $objAlteracaoDTO = new ProtocoloExpedienteDTO();
        $objAlteracaoDTO->setNumIdProtocoloExpediente($numIdProtocoloExpediente);
        $objAlteracaoDTO->setStrUnidadeAtual($strUnidadeDestino);
        $objAlteracaoDTO->setStrStatus('EM_TRAMITACAO');
        $this->alterar($objAlteracaoDTO);
    }

    public function arquivarExpediente($numIdProtocoloExpediente) {
        $objDTO = new ProtocoloExpedienteDTO();
        $objDTO->setNumIdProtocoloExpediente($numIdProtocoloExpediente);
        $objDTO->setStrStatus('ARQUIVADO');

        $this->alterar($objDTO);
    }

    private function gerarNumeroProtocolo() {
        return date('Y').'-'.str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
    }
}
