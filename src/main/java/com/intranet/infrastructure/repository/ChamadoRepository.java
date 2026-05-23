package com.intranet.infrastructure.repository;

import com.intranet.domain.model.Chamado;
import org.springframework.stereotype.Repository;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbEnhancedClient;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbTable;
import software.amazon.awssdk.enhanced.dynamodb.TableSchema;

import jakarta.annotation.PostConstruct;

@Repository
public class ChamadoRepository {

    private final DynamoDbEnhancedClient enhancedClient;
    private DynamoDbTable<Chamado> chamadoTable;

    public ChamadoRepository(DynamoDbEnhancedClient enhancedClient) {
        this.enhancedClient = enhancedClient;
    }

    @PostConstruct
    public void init() {
        this.chamadoTable = enhancedClient.table("chamados", TableSchema.fromBean(Chamado.class));
    }

    public void save(Chamado chamado) {
        chamadoTable.putItem(chamado);
    }
}
