<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeTableMetasWithoutColumn请求参数结构体
 *
 * @method integer getPageNumber() 获取<p>分页页码</p>
 * @method void setPageNumber(integer $PageNumber) 设置<p>分页页码</p>
 * @method integer getPageSize() 获取<p>分页大小</p>
 * @method void setPageSize(integer $PageSize) 设置<p>分页大小</p>
 * @method array getFilters() 获取<p>过滤字段:dbName-数据库名称bizCatalogIds-资产目录IDDataLayerUuid-数仓分层IDownerAccount-负责人IDassetStatus-资产状态：1-已上架 0-未上架assetLevel-资产等级：40-核心30-重要 20-一般 10-临时 msTypes-数据源类型：例如TENCENT_MYSQL-腾讯云MySQL，数据源类型ID可参考[  {    &quot;DisplayName&quot;: &quot;TCHouse-P&quot;,    &quot;Id&quot;: &quot;TCHOUSE_P&quot;  },  {    &quot;DisplayName&quot;: &quot;Iceberg&quot;,    &quot;Id&quot;: &quot;ICEBERG&quot;  },  {    &quot;DisplayName&quot;: &quot;Hive&quot;,    &quot;Id&quot;: &quot;HIVE&quot;  },  {    &quot;DisplayName&quot;: &quot;HBase&quot;,    &quot;Id&quot;: &quot;HBASE&quot;  },  {    &quot;DisplayName&quot;: &quot;DLC&quot;,    &quot;Id&quot;: &quot;DLC&quot;  },  {    &quot;DisplayName&quot;: &quot;腾讯云MySQL&quot;,    &quot;Id&quot;: &quot;TENCENT_MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;TCHouse-D&quot;,    &quot;Id&quot;: &quot;TCHOUSE_D&quot;  },  {    &quot;DisplayName&quot;: &quot;TCHouse-C&quot;,    &quot;Id&quot;: &quot;TCHOUSE_C&quot;  },  {    &quot;DisplayName&quot;: &quot;EMR StarRocks&quot;,    &quot;Id&quot;: &quot;EMR_STARROCKS&quot;  },  {    &quot;DisplayName&quot;: &quot;Doris&quot;,    &quot;Id&quot;: &quot;DORIS&quot;  },  {    &quot;DisplayName&quot;: &quot;MySQL&quot;,    &quot;Id&quot;: &quot;MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;Oracle&quot;,    &quot;Id&quot;: &quot;ORACLE&quot;  },  {    &quot;DisplayName&quot;: &quot;PostgreSQL&quot;,    &quot;Id&quot;: &quot;POSTGRE&quot;  },  {    &quot;DisplayName&quot;: &quot;SQL Server&quot;,    &quot;Id&quot;: &quot;SQLSERVER&quot;  },  {    &quot;DisplayName&quot;: &quot;TDSQL PostgreSQL&quot;,    &quot;Id&quot;: &quot;TDSQL_POSTGRE&quot;  },  {    &quot;DisplayName&quot;: &quot;Greenplum&quot;,    &quot;Id&quot;: &quot;GREENPLUM&quot;  },  {    &quot;DisplayName&quot;: &quot;StarRocks&quot;,    &quot;Id&quot;: &quot;STARROCKS&quot;  },  {    &quot;DisplayName&quot;: &quot;ClickHouse&quot;,    &quot;Id&quot;: &quot;CLICKHOUSE&quot;  },  {    &quot;DisplayName&quot;: &quot;INFLUXDB&quot;,    &quot;Id&quot;: &quot;INFLUXDB&quot;  },  {    &quot;DisplayName&quot;: &quot;达梦DM&quot;,    &quot;Id&quot;: &quot;DM&quot;  },  {    &quot;DisplayName&quot;: &quot;OceanBase&quot;,    &quot;Id&quot;: &quot;OCEANBASE&quot;  },  {    &quot;DisplayName&quot;: &quot;TDSQL MySQL&quot;,    &quot;Id&quot;: &quot;TDSQL_MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;GaussDB&quot;,    &quot;Id&quot;: &quot;GAUSSDB&quot;  }]projectIds-归属项目IDkeyword-关键字，支持表名/表中文名/数据库名</p>
 * @method void setFilters(array $Filters) 设置<p>过滤字段:dbName-数据库名称bizCatalogIds-资产目录IDDataLayerUuid-数仓分层IDownerAccount-负责人IDassetStatus-资产状态：1-已上架 0-未上架assetLevel-资产等级：40-核心30-重要 20-一般 10-临时 msTypes-数据源类型：例如TENCENT_MYSQL-腾讯云MySQL，数据源类型ID可参考[  {    &quot;DisplayName&quot;: &quot;TCHouse-P&quot;,    &quot;Id&quot;: &quot;TCHOUSE_P&quot;  },  {    &quot;DisplayName&quot;: &quot;Iceberg&quot;,    &quot;Id&quot;: &quot;ICEBERG&quot;  },  {    &quot;DisplayName&quot;: &quot;Hive&quot;,    &quot;Id&quot;: &quot;HIVE&quot;  },  {    &quot;DisplayName&quot;: &quot;HBase&quot;,    &quot;Id&quot;: &quot;HBASE&quot;  },  {    &quot;DisplayName&quot;: &quot;DLC&quot;,    &quot;Id&quot;: &quot;DLC&quot;  },  {    &quot;DisplayName&quot;: &quot;腾讯云MySQL&quot;,    &quot;Id&quot;: &quot;TENCENT_MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;TCHouse-D&quot;,    &quot;Id&quot;: &quot;TCHOUSE_D&quot;  },  {    &quot;DisplayName&quot;: &quot;TCHouse-C&quot;,    &quot;Id&quot;: &quot;TCHOUSE_C&quot;  },  {    &quot;DisplayName&quot;: &quot;EMR StarRocks&quot;,    &quot;Id&quot;: &quot;EMR_STARROCKS&quot;  },  {    &quot;DisplayName&quot;: &quot;Doris&quot;,    &quot;Id&quot;: &quot;DORIS&quot;  },  {    &quot;DisplayName&quot;: &quot;MySQL&quot;,    &quot;Id&quot;: &quot;MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;Oracle&quot;,    &quot;Id&quot;: &quot;ORACLE&quot;  },  {    &quot;DisplayName&quot;: &quot;PostgreSQL&quot;,    &quot;Id&quot;: &quot;POSTGRE&quot;  },  {    &quot;DisplayName&quot;: &quot;SQL Server&quot;,    &quot;Id&quot;: &quot;SQLSERVER&quot;  },  {    &quot;DisplayName&quot;: &quot;TDSQL PostgreSQL&quot;,    &quot;Id&quot;: &quot;TDSQL_POSTGRE&quot;  },  {    &quot;DisplayName&quot;: &quot;Greenplum&quot;,    &quot;Id&quot;: &quot;GREENPLUM&quot;  },  {    &quot;DisplayName&quot;: &quot;StarRocks&quot;,    &quot;Id&quot;: &quot;STARROCKS&quot;  },  {    &quot;DisplayName&quot;: &quot;ClickHouse&quot;,    &quot;Id&quot;: &quot;CLICKHOUSE&quot;  },  {    &quot;DisplayName&quot;: &quot;INFLUXDB&quot;,    &quot;Id&quot;: &quot;INFLUXDB&quot;  },  {    &quot;DisplayName&quot;: &quot;达梦DM&quot;,    &quot;Id&quot;: &quot;DM&quot;  },  {    &quot;DisplayName&quot;: &quot;OceanBase&quot;,    &quot;Id&quot;: &quot;OCEANBASE&quot;  },  {    &quot;DisplayName&quot;: &quot;TDSQL MySQL&quot;,    &quot;Id&quot;: &quot;TDSQL_MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;GaussDB&quot;,    &quot;Id&quot;: &quot;GAUSSDB&quot;  }]projectIds-归属项目IDkeyword-关键字，支持表名/表中文名/数据库名</p>
 * @method array getOrderFields() 获取<p>排序字段</p>
 * @method void setOrderFields(array $OrderFields) 设置<p>排序字段</p>
 */
class DescribeTableMetasWithoutColumnRequest extends AbstractModel
{
    /**
     * @var integer <p>分页页码</p>
     */
    public $PageNumber;

    /**
     * @var integer <p>分页大小</p>
     */
    public $PageSize;

    /**
     * @var array <p>过滤字段:dbName-数据库名称bizCatalogIds-资产目录IDDataLayerUuid-数仓分层IDownerAccount-负责人IDassetStatus-资产状态：1-已上架 0-未上架assetLevel-资产等级：40-核心30-重要 20-一般 10-临时 msTypes-数据源类型：例如TENCENT_MYSQL-腾讯云MySQL，数据源类型ID可参考[  {    &quot;DisplayName&quot;: &quot;TCHouse-P&quot;,    &quot;Id&quot;: &quot;TCHOUSE_P&quot;  },  {    &quot;DisplayName&quot;: &quot;Iceberg&quot;,    &quot;Id&quot;: &quot;ICEBERG&quot;  },  {    &quot;DisplayName&quot;: &quot;Hive&quot;,    &quot;Id&quot;: &quot;HIVE&quot;  },  {    &quot;DisplayName&quot;: &quot;HBase&quot;,    &quot;Id&quot;: &quot;HBASE&quot;  },  {    &quot;DisplayName&quot;: &quot;DLC&quot;,    &quot;Id&quot;: &quot;DLC&quot;  },  {    &quot;DisplayName&quot;: &quot;腾讯云MySQL&quot;,    &quot;Id&quot;: &quot;TENCENT_MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;TCHouse-D&quot;,    &quot;Id&quot;: &quot;TCHOUSE_D&quot;  },  {    &quot;DisplayName&quot;: &quot;TCHouse-C&quot;,    &quot;Id&quot;: &quot;TCHOUSE_C&quot;  },  {    &quot;DisplayName&quot;: &quot;EMR StarRocks&quot;,    &quot;Id&quot;: &quot;EMR_STARROCKS&quot;  },  {    &quot;DisplayName&quot;: &quot;Doris&quot;,    &quot;Id&quot;: &quot;DORIS&quot;  },  {    &quot;DisplayName&quot;: &quot;MySQL&quot;,    &quot;Id&quot;: &quot;MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;Oracle&quot;,    &quot;Id&quot;: &quot;ORACLE&quot;  },  {    &quot;DisplayName&quot;: &quot;PostgreSQL&quot;,    &quot;Id&quot;: &quot;POSTGRE&quot;  },  {    &quot;DisplayName&quot;: &quot;SQL Server&quot;,    &quot;Id&quot;: &quot;SQLSERVER&quot;  },  {    &quot;DisplayName&quot;: &quot;TDSQL PostgreSQL&quot;,    &quot;Id&quot;: &quot;TDSQL_POSTGRE&quot;  },  {    &quot;DisplayName&quot;: &quot;Greenplum&quot;,    &quot;Id&quot;: &quot;GREENPLUM&quot;  },  {    &quot;DisplayName&quot;: &quot;StarRocks&quot;,    &quot;Id&quot;: &quot;STARROCKS&quot;  },  {    &quot;DisplayName&quot;: &quot;ClickHouse&quot;,    &quot;Id&quot;: &quot;CLICKHOUSE&quot;  },  {    &quot;DisplayName&quot;: &quot;INFLUXDB&quot;,    &quot;Id&quot;: &quot;INFLUXDB&quot;  },  {    &quot;DisplayName&quot;: &quot;达梦DM&quot;,    &quot;Id&quot;: &quot;DM&quot;  },  {    &quot;DisplayName&quot;: &quot;OceanBase&quot;,    &quot;Id&quot;: &quot;OCEANBASE&quot;  },  {    &quot;DisplayName&quot;: &quot;TDSQL MySQL&quot;,    &quot;Id&quot;: &quot;TDSQL_MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;GaussDB&quot;,    &quot;Id&quot;: &quot;GAUSSDB&quot;  }]projectIds-归属项目IDkeyword-关键字，支持表名/表中文名/数据库名</p>
     */
    public $Filters;

    /**
     * @var array <p>排序字段</p>
     */
    public $OrderFields;

    /**
     * @param integer $PageNumber <p>分页页码</p>
     * @param integer $PageSize <p>分页大小</p>
     * @param array $Filters <p>过滤字段:dbName-数据库名称bizCatalogIds-资产目录IDDataLayerUuid-数仓分层IDownerAccount-负责人IDassetStatus-资产状态：1-已上架 0-未上架assetLevel-资产等级：40-核心30-重要 20-一般 10-临时 msTypes-数据源类型：例如TENCENT_MYSQL-腾讯云MySQL，数据源类型ID可参考[  {    &quot;DisplayName&quot;: &quot;TCHouse-P&quot;,    &quot;Id&quot;: &quot;TCHOUSE_P&quot;  },  {    &quot;DisplayName&quot;: &quot;Iceberg&quot;,    &quot;Id&quot;: &quot;ICEBERG&quot;  },  {    &quot;DisplayName&quot;: &quot;Hive&quot;,    &quot;Id&quot;: &quot;HIVE&quot;  },  {    &quot;DisplayName&quot;: &quot;HBase&quot;,    &quot;Id&quot;: &quot;HBASE&quot;  },  {    &quot;DisplayName&quot;: &quot;DLC&quot;,    &quot;Id&quot;: &quot;DLC&quot;  },  {    &quot;DisplayName&quot;: &quot;腾讯云MySQL&quot;,    &quot;Id&quot;: &quot;TENCENT_MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;TCHouse-D&quot;,    &quot;Id&quot;: &quot;TCHOUSE_D&quot;  },  {    &quot;DisplayName&quot;: &quot;TCHouse-C&quot;,    &quot;Id&quot;: &quot;TCHOUSE_C&quot;  },  {    &quot;DisplayName&quot;: &quot;EMR StarRocks&quot;,    &quot;Id&quot;: &quot;EMR_STARROCKS&quot;  },  {    &quot;DisplayName&quot;: &quot;Doris&quot;,    &quot;Id&quot;: &quot;DORIS&quot;  },  {    &quot;DisplayName&quot;: &quot;MySQL&quot;,    &quot;Id&quot;: &quot;MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;Oracle&quot;,    &quot;Id&quot;: &quot;ORACLE&quot;  },  {    &quot;DisplayName&quot;: &quot;PostgreSQL&quot;,    &quot;Id&quot;: &quot;POSTGRE&quot;  },  {    &quot;DisplayName&quot;: &quot;SQL Server&quot;,    &quot;Id&quot;: &quot;SQLSERVER&quot;  },  {    &quot;DisplayName&quot;: &quot;TDSQL PostgreSQL&quot;,    &quot;Id&quot;: &quot;TDSQL_POSTGRE&quot;  },  {    &quot;DisplayName&quot;: &quot;Greenplum&quot;,    &quot;Id&quot;: &quot;GREENPLUM&quot;  },  {    &quot;DisplayName&quot;: &quot;StarRocks&quot;,    &quot;Id&quot;: &quot;STARROCKS&quot;  },  {    &quot;DisplayName&quot;: &quot;ClickHouse&quot;,    &quot;Id&quot;: &quot;CLICKHOUSE&quot;  },  {    &quot;DisplayName&quot;: &quot;INFLUXDB&quot;,    &quot;Id&quot;: &quot;INFLUXDB&quot;  },  {    &quot;DisplayName&quot;: &quot;达梦DM&quot;,    &quot;Id&quot;: &quot;DM&quot;  },  {    &quot;DisplayName&quot;: &quot;OceanBase&quot;,    &quot;Id&quot;: &quot;OCEANBASE&quot;  },  {    &quot;DisplayName&quot;: &quot;TDSQL MySQL&quot;,    &quot;Id&quot;: &quot;TDSQL_MYSQL&quot;  },  {    &quot;DisplayName&quot;: &quot;GaussDB&quot;,    &quot;Id&quot;: &quot;GAUSSDB&quot;  }]projectIds-归属项目IDkeyword-关键字，支持表名/表中文名/数据库名</p>
     * @param array $OrderFields <p>排序字段</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("PageNumber",$param) and $param["PageNumber"] !== null) {
            $this->PageNumber = $param["PageNumber"];
        }

        if (array_key_exists("PageSize",$param) and $param["PageSize"] !== null) {
            $this->PageSize = $param["PageSize"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new Filter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("OrderFields",$param) and $param["OrderFields"] !== null) {
            $this->OrderFields = [];
            foreach ($param["OrderFields"] as $key => $value){
                $obj = new OrderField();
                $obj->deserialize($value);
                array_push($this->OrderFields, $obj);
            }
        }
    }
}
