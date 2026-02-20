# Sistema de Protocolo de Expedientes (Prefeitura Municipal)

Este módulo adiciona uma base para gestão de expedientes de prefeitura com as seguintes capacidades:

- Cadastro de expediente com número de protocolo automático;
- Controle de unidade de origem e unidade atual;
- Tramitação entre unidades;
- Mudança de status (`ABERTO`, `EM_TRAMITACAO`, `ARQUIVADO`);
- Consulta por número de protocolo, status e unidade atual.

## Estrutura criada

- `src/dto/ProtocoloExpedienteDTO.php`: DTO do expediente;
- `src/dto/TramitacaoExpedienteDTO.php`: DTO do histórico de tramitação;
- `src/bd/ProtocoloExpedienteBD.php`: camada de persistência com consulta por filtros;
- `src/rn/ProtocoloExpedienteRN.php`: regras de negócio de cadastro, tramitação, arquivamento e consulta.

## Modelo de tabelas sugerido

```sql
CREATE TABLE md_pi_expediente (
    id_md_pi_expediente INTEGER PRIMARY KEY,
    numero_protocolo VARCHAR(20) NOT NULL,
    tipo_expediente VARCHAR(100) NOT NULL,
    assunto VARCHAR(250) NOT NULL,
    nome_interessado VARCHAR(200) NOT NULL,
    documento_identificacao VARCHAR(30) NULL,
    unidade_origem VARCHAR(120) NOT NULL,
    unidade_atual VARCHAR(120) NOT NULL,
    status VARCHAR(20) NOT NULL,
    dth_cadastro TIMESTAMP NOT NULL,
    dth_atualizacao TIMESTAMP NOT NULL
);

CREATE TABLE md_pi_expediente_tramite (
    id_md_pi_expediente_tramite INTEGER PRIMARY KEY,
    id_md_pi_expediente INTEGER NOT NULL,
    unidade_origem VARCHAR(120) NOT NULL,
    unidade_destino VARCHAR(120) NOT NULL,
    observacao VARCHAR(500) NULL,
    dth_tramitacao TIMESTAMP NOT NULL,
    CONSTRAINT fk_pi_exp_tramite FOREIGN KEY (id_md_pi_expediente)
        REFERENCES md_pi_expediente(id_md_pi_expediente)
);
```

## Fluxo operacional

1. Protocolo é cadastrado com status inicial `ABERTO`.
2. Ao tramitar, o sistema registra histórico em `md_pi_expediente_tramite` e atualiza a unidade atual.
3. Ao concluir, expediente pode ser arquivado com status `ARQUIVADO`.
