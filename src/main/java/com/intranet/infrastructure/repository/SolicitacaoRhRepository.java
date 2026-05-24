package com.intranet.infrastructure.repository;

import com.intranet.domain.model.SolicitacaoRh;
import org.springframework.stereotype.Repository;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbEnhancedClient;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbTable;
import software.amazon.awssdk.enhanced.dynamodb.TableSchema;

import jakarta.annotation.PostConstruct;

@Repository
public class SolicitacaoRhRepository {

    private final DynamoDbEnhancedClient enhancedClient;
    private DynamoDbTable<SolicitacaoRh> rhTable;

    public SolicitacaoRhRepository(DynamoDbEnhancedClient enhancedClient) {
        this.enhancedClient = enhancedClient;
    }

    @PostConstruct
    public void init() {
        this.rhTable = enhancedClient.table("solicitacoes_rh", TableSchema.fromBean(SolicitacaoRh.class));
    }

    public void save(SolicitacaoRh solicitacao) {
        rhTable.putItem(solicitacao);
    }

    public java.util.List<SolicitacaoRh> findAll() {
        return rhTable.scan().items().stream().toList();
    }

    public SolicitacaoRh findById(String id) {
        return rhTable.getItem(r -> r.key(k -> k.partitionValue(id)));
    }

    public void update(SolicitacaoRh solicitacao) {
        rhTable.updateItem(solicitacao);
    }
}
