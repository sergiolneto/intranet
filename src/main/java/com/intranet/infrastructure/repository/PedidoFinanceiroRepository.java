package com.intranet.infrastructure.repository;

import com.intranet.domain.model.PedidoFinanceiro;
import org.springframework.stereotype.Repository;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbEnhancedClient;
import software.amazon.awssdk.enhanced.dynamodb.DynamoDbTable;
import software.amazon.awssdk.enhanced.dynamodb.TableSchema;

import jakarta.annotation.PostConstruct;

@Repository
public class PedidoFinanceiroRepository {

    private final DynamoDbEnhancedClient enhancedClient;
    private DynamoDbTable<PedidoFinanceiro> pedidoTable;

    public PedidoFinanceiroRepository(DynamoDbEnhancedClient enhancedClient) {
        this.enhancedClient = enhancedClient;
    }

    @PostConstruct
    public void init() {
        this.pedidoTable = enhancedClient.table("pedidos_financeiros", TableSchema.fromBean(PedidoFinanceiro.class));
    }

    public void save(PedidoFinanceiro pedido) {
        pedidoTable.putItem(pedido);
    }

    public java.util.List<PedidoFinanceiro> findAll() {
        return pedidoTable.scan().items().stream().toList();
    }

    public PedidoFinanceiro findById(String id) {
        return pedidoTable.getItem(r -> r.key(k -> k.partitionValue(id)));
    }

    public void update(PedidoFinanceiro pedido) {
        pedidoTable.updateItem(pedido);
    }
}
