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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeProcessListV2请求参数结构体
 *
 * @method string getProduct() 获取<p>服务产品类型，支持值包括：mysql（云数据库 MySQL）、cynosdb（云原生数据库 CynosDB）、tdstore（TDSQL TDStore）、postgres（云数据库 PostgreSQL）、mongodb（云数据库 MongoDB）、redis（云数据库 Redis）。</p>
 * @method void setProduct(string $Product) 设置<p>服务产品类型，支持值包括：mysql（云数据库 MySQL）、cynosdb（云原生数据库 CynosDB）、tdstore（TDSQL TDStore）、postgres（云数据库 PostgreSQL）、mongodb（云数据库 MongoDB）、redis（云数据库 Redis）。</p>
 * @method string getInstanceId() 获取<p>实例ID。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID。</p>
 * @method string getInstanceNodeId() 获取<p>实例节点ID。</p>
 * @method void setInstanceNodeId(string $InstanceNodeId) 设置<p>实例节点ID。</p>
 * @method array getNodeIds() 获取<p>节点ID列表。</p>
 * @method void setNodeIds(array $NodeIds) 设置<p>节点ID列表。</p>
 * @method integer getLimit() 获取<p>查询数目，默认为20。</p>
 * @method void setLimit(integer $Limit) 设置<p>查询数目，默认为20。</p>
 * @method boolean getStatistics() 获取<p>是否返回统计信息。</p>
 * @method void setStatistics(boolean $Statistics) 设置<p>是否返回统计信息。</p>
 * @method DescribeProcessListMysqlParams getMysql() 获取<p>MySQL系列产品(mysql, cynosdb, dcdb, mariadb, tdstore, dbbrain-mysql)特有参数。</p>
 * @method void setMysql(DescribeProcessListMysqlParams $Mysql) 设置<p>MySQL系列产品(mysql, cynosdb, dcdb, mariadb, tdstore, dbbrain-mysql)特有参数。</p>
 * @method DescribeProcessListMongodbParams getMongodb() 获取<p>MongoDB特有参数。</p>
 * @method void setMongodb(DescribeProcessListMongodbParams $Mongodb) 设置<p>MongoDB特有参数。</p>
 * @method DescribeProcessListPostgresParams getPostgres() 获取<p>PostgreSQL特有参数。</p>
 * @method void setPostgres(DescribeProcessListPostgresParams $Postgres) 设置<p>PostgreSQL特有参数。</p>
 * @method DescribeProcessListRedisParams getRedis() 获取<p>Redis特有参数。</p>
 * @method void setRedis(DescribeProcessListRedisParams $Redis) 设置<p>Redis特有参数。</p>
 * @method DescribeProcessListSqlServerParams getSqlserver() 获取<p>SQL Server特有参数。</p>
 * @method void setSqlserver(DescribeProcessListSqlServerParams $Sqlserver) 设置<p>SQL Server特有参数。</p>
 */
class DescribeProcessListV2Request extends AbstractModel
{
    /**
     * @var string <p>服务产品类型，支持值包括：mysql（云数据库 MySQL）、cynosdb（云原生数据库 CynosDB）、tdstore（TDSQL TDStore）、postgres（云数据库 PostgreSQL）、mongodb（云数据库 MongoDB）、redis（云数据库 Redis）。</p>
     */
    public $Product;

    /**
     * @var string <p>实例ID。</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例节点ID。</p>
     */
    public $InstanceNodeId;

    /**
     * @var array <p>节点ID列表。</p>
     */
    public $NodeIds;

    /**
     * @var integer <p>查询数目，默认为20。</p>
     */
    public $Limit;

    /**
     * @var boolean <p>是否返回统计信息。</p>
     */
    public $Statistics;

    /**
     * @var DescribeProcessListMysqlParams <p>MySQL系列产品(mysql, cynosdb, dcdb, mariadb, tdstore, dbbrain-mysql)特有参数。</p>
     */
    public $Mysql;

    /**
     * @var DescribeProcessListMongodbParams <p>MongoDB特有参数。</p>
     */
    public $Mongodb;

    /**
     * @var DescribeProcessListPostgresParams <p>PostgreSQL特有参数。</p>
     */
    public $Postgres;

    /**
     * @var DescribeProcessListRedisParams <p>Redis特有参数。</p>
     */
    public $Redis;

    /**
     * @var DescribeProcessListSqlServerParams <p>SQL Server特有参数。</p>
     */
    public $Sqlserver;

    /**
     * @param string $Product <p>服务产品类型，支持值包括：mysql（云数据库 MySQL）、cynosdb（云原生数据库 CynosDB）、tdstore（TDSQL TDStore）、postgres（云数据库 PostgreSQL）、mongodb（云数据库 MongoDB）、redis（云数据库 Redis）。</p>
     * @param string $InstanceId <p>实例ID。</p>
     * @param string $InstanceNodeId <p>实例节点ID。</p>
     * @param array $NodeIds <p>节点ID列表。</p>
     * @param integer $Limit <p>查询数目，默认为20。</p>
     * @param boolean $Statistics <p>是否返回统计信息。</p>
     * @param DescribeProcessListMysqlParams $Mysql <p>MySQL系列产品(mysql, cynosdb, dcdb, mariadb, tdstore, dbbrain-mysql)特有参数。</p>
     * @param DescribeProcessListMongodbParams $Mongodb <p>MongoDB特有参数。</p>
     * @param DescribeProcessListPostgresParams $Postgres <p>PostgreSQL特有参数。</p>
     * @param DescribeProcessListRedisParams $Redis <p>Redis特有参数。</p>
     * @param DescribeProcessListSqlServerParams $Sqlserver <p>SQL Server特有参数。</p>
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceNodeId",$param) and $param["InstanceNodeId"] !== null) {
            $this->InstanceNodeId = $param["InstanceNodeId"];
        }

        if (array_key_exists("NodeIds",$param) and $param["NodeIds"] !== null) {
            $this->NodeIds = $param["NodeIds"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("Statistics",$param) and $param["Statistics"] !== null) {
            $this->Statistics = $param["Statistics"];
        }

        if (array_key_exists("Mysql",$param) and $param["Mysql"] !== null) {
            $this->Mysql = new DescribeProcessListMysqlParams();
            $this->Mysql->deserialize($param["Mysql"]);
        }

        if (array_key_exists("Mongodb",$param) and $param["Mongodb"] !== null) {
            $this->Mongodb = new DescribeProcessListMongodbParams();
            $this->Mongodb->deserialize($param["Mongodb"]);
        }

        if (array_key_exists("Postgres",$param) and $param["Postgres"] !== null) {
            $this->Postgres = new DescribeProcessListPostgresParams();
            $this->Postgres->deserialize($param["Postgres"]);
        }

        if (array_key_exists("Redis",$param) and $param["Redis"] !== null) {
            $this->Redis = new DescribeProcessListRedisParams();
            $this->Redis->deserialize($param["Redis"]);
        }

        if (array_key_exists("Sqlserver",$param) and $param["Sqlserver"] !== null) {
            $this->Sqlserver = new DescribeProcessListSqlServerParams();
            $this->Sqlserver->deserialize($param["Sqlserver"]);
        }
    }
}
