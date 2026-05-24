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

    public java.util.List<Chamado> findAll() {
        return chamadoTable.scan().items().stream().toList();
    }

    public Chamado findById(String id) {
        return chamadoTable.getItem(r -> r.key(k -> k.partitionValue(id)));
    }

    public void update(Chamado chamado) {
        chamadoTable.updateItem(chamado);
    }
}
