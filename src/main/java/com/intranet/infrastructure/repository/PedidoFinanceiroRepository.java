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
}
