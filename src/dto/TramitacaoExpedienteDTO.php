<?php

require_once DIR_SEI_WEB.'/SEI.php';

class TramitacaoExpedienteDTO extends InfraDTO {

    public function getStrNomeTabela() {
        return 'md_pi_expediente_tramite';
    }

    public function montar() {
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_NUM, 'IdTramitacaoExpediente', 'id_md_pi_expediente_tramite');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_NUM, 'IdProtocoloExpediente', 'id_md_pi_expediente');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'UnidadeOrigem', 'unidade_origem');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'UnidadeDestino', 'unidade_destino');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_STR, 'Observacao', 'observacao');
        $this->adicionarAtributoTabela(InfraDTO::$PREFIXO_DTH, 'DataTramitacao', 'dth_tramitacao');

        $this->configurarPK('IdTramitacaoExpediente', InfraDTO::$TIPO_PK_NATIVA);
        $this->configurarFK('IdProtocoloExpediente', 'md_pi_expediente', 'id_md_pi_expediente', InfraDTO::$TIPO_FK_OBRIGATORIA);
    }
}
