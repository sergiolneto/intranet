package com.intranet.infrastructure.repository;

import com.intranet.domain.model.Venda;
import org.springframework.stereotype.Repository;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbEnhancedClient;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbTable;
import software.amazon.awssdk.enhanced.dynamodb.TableSchema;

import jakarta.annotation.PostConstruct;
import java.util.List;

@Repository
public class VendaRepository {

    private final DynamoDbEnhancedClient enhancedClient;
    private DynamoDbTable<Venda> vendaTable;

    public VendaRepository(DynamoDbEnhancedClient enhancedClient) {
        this.enhancedClient = enhancedClient;
    }

    @PostConstruct
    public void init() {
        this.vendaTable = enhancedClient.table("vendas", TableSchema.fromBean(Venda.class));
    }

    public void save(Venda venda) {
        vendaTable.putItem(venda);
    }

    public List<Venda> findAll() {
        return vendaTable.scan().items().stream().toList();
    }

    public Venda findById(String id) {
        return vendaTable.getItem(r -> r.key(k -> k.partitionValue(id)));
    }

    public void update(Venda venda) {
        vendaTable.updateItem(venda);
    }
}
