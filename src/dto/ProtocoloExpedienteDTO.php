<?php

require_once DIR_SEI_WEB.'/SEI.php';

class ProtocoloExpedienteDTO extends InfraDTO {

    public function getStrNomeTabela() {
        return 'md_pi_expediente';
    }

    public function montar() {
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_NUM, 'IdProtocoloExpediente', 'id_md_pi_expediente');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'NumeroProtocolo', 'numero_protocolo');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'TipoExpediente', 'tipo_expediente');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'Assunto', 'assunto');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'NomeInteressado', 'nome_interessado');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'DocumentoIdentificacao', 'documento_identificacao');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'UnidadeOrigem', 'unidade_origem');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'UnidadeAtual', 'unidade_atual');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'Status', 'status');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_DTH, 'Cadastro', 'dth_cadastro');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_DTH, 'Atualizacao', 'dth_atualizacao');

        $this->configurarPK('IdProtocoloExpediente', InfraDTO::$TIPO_PK_NATIVA);
    }
}
