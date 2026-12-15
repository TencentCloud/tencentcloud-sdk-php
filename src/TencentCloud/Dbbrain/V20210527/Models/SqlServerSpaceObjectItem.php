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
 * SQL Server 产品空间对象项。字段结构与 MysqlSpaceObjectItem 同构，无 FragRatio / PhysicalFileSize。库级查询额外返回 LogLength（日志空间，MB），恒等式：DataLength + LogLength = TotalLength。
 *
 * @method string getTableSchema() 获取数据库名。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableSchema(string $TableSchema) 设置数据库名。
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableName() 获取表名（Level=TABLE 时返回），库内限定名 schema.table。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableName(string $TableName) 设置表名（Level=TABLE 时返回），库内限定名 schema.table。
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEngine() 获取存储引擎标识（Level=TABLE 时返回），固定为 SqlServer。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngine(string $Engine) 设置存储引擎标识（Level=TABLE 时返回），固定为 SqlServer。
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTableStatus() 获取表状态（仅单表查询返回；取值：-1 库表最新一次采集不到或实例超限不拉取，0 正在拉取，1 拉取完成；该字段仅针对实例级别）。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableStatus(integer $TableStatus) 设置表状态（仅单表查询返回；取值：-1 库表最新一次采集不到或实例超限不拉取，0 正在拉取，1 拉取完成；该字段仅针对实例级别）。
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTableRows() 获取行数。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableRows(integer $TableRows) 设置行数。
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getTotalLength() 获取总使用空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTotalLength(float $TotalLength) 设置总使用空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getDataLength() 获取数据空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataLength(float $DataLength) 设置数据空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getIndexLength() 获取索引空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIndexLength(float $IndexLength) 设置索引空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getLogLength() 获取日志空间（MB），SQL Server 库级查询独有指标；恒等式：DataLength + LogLength = TotalLength。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLogLength(float $LogLength) 设置日志空间（MB），SQL Server 库级查询独有指标；恒等式：DataLength + LogLength = TotalLength。
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getDataFree() 获取碎片空间（MB），对应保留空洞 reserved-used。
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataFree(float $DataFree) 设置碎片空间（MB），对应保留空洞 reserved-used。
注意：此字段可能返回 null，表示取不到有效值。
 */
class SqlServerSpaceObjectItem extends AbstractModel
{
    /**
     * @var string 数据库名。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableSchema;

    /**
     * @var string 表名（Level=TABLE 时返回），库内限定名 schema.table。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableName;

    /**
     * @var string 存储引擎标识（Level=TABLE 时返回），固定为 SqlServer。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Engine;

    /**
     * @var integer 表状态（仅单表查询返回；取值：-1 库表最新一次采集不到或实例超限不拉取，0 正在拉取，1 拉取完成；该字段仅针对实例级别）。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableStatus;

    /**
     * @var integer 行数。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableRows;

    /**
     * @var float 总使用空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TotalLength;

    /**
     * @var float 数据空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataLength;

    /**
     * @var float 索引空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IndexLength;

    /**
     * @var float 日志空间（MB），SQL Server 库级查询独有指标；恒等式：DataLength + LogLength = TotalLength。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LogLength;

    /**
     * @var float 碎片空间（MB），对应保留空洞 reserved-used。
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataFree;

    /**
     * @param string $TableSchema 数据库名。
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableName 表名（Level=TABLE 时返回），库内限定名 schema.table。
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Engine 存储引擎标识（Level=TABLE 时返回），固定为 SqlServer。
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TableStatus 表状态（仅单表查询返回；取值：-1 库表最新一次采集不到或实例超限不拉取，0 正在拉取，1 拉取完成；该字段仅针对实例级别）。
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TableRows 行数。
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $TotalLength 总使用空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $DataLength 数据空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $IndexLength 索引空间（MB）。
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $LogLength 日志空间（MB），SQL Server 库级查询独有指标；恒等式：DataLength + LogLength = TotalLength。
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $DataFree 碎片空间（MB），对应保留空洞 reserved-used。
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("TableSchema",$param) and $param["TableSchema"] !== null) {
            $this->TableSchema = $param["TableSchema"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("Engine",$param) and $param["Engine"] !== null) {
            $this->Engine = $param["Engine"];
        }

        if (array_key_exists("TableStatus",$param) and $param["TableStatus"] !== null) {
            $this->TableStatus = $param["TableStatus"];
        }

        if (array_key_exists("TableRows",$param) and $param["TableRows"] !== null) {
            $this->TableRows = $param["TableRows"];
        }

        if (array_key_exists("TotalLength",$param) and $param["TotalLength"] !== null) {
            $this->TotalLength = $param["TotalLength"];
        }

        if (array_key_exists("DataLength",$param) and $param["DataLength"] !== null) {
            $this->DataLength = $param["DataLength"];
        }

        if (array_key_exists("IndexLength",$param) and $param["IndexLength"] !== null) {
            $this->IndexLength = $param["IndexLength"];
        }

        if (array_key_exists("LogLength",$param) and $param["LogLength"] !== null) {
            $this->LogLength = $param["LogLength"];
        }

        if (array_key_exists("DataFree",$param) and $param["DataFree"] !== null) {
            $this->DataFree = $param["DataFree"];
        }
    }
}
