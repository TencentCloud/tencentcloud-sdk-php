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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GenerateCreateMangedTableSql请求参数结构体
 *
 * @method TableBaseInfo getTableBaseInfo() 获取<p>表基本信息</p>
 * @method void setTableBaseInfo(TableBaseInfo $TableBaseInfo) 设置<p>表基本信息</p>
 * @method array getColumns() 获取<p>表字段信息</p>
 * @method void setColumns(array $Columns) 设置<p>表字段信息</p>
 * @method array getPartitions() 获取<p>表分区信息</p>
 * @method void setPartitions(array $Partitions) 设置<p>表分区信息</p>
 * @method array getProperties() 获取<p>表属性信息</p>
 * @method void setProperties(array $Properties) 设置<p>表属性信息</p>
 * @method array getUpsertKeys() 获取<p>V2 upsert表 upsert键</p>
 * @method void setUpsertKeys(array $UpsertKeys) 设置<p>V2 upsert表 upsert键</p>
 */
class GenerateCreateMangedTableSqlRequest extends AbstractModel
{
    /**
     * @var TableBaseInfo <p>表基本信息</p>
     */
    public $TableBaseInfo;

    /**
     * @var array <p>表字段信息</p>
     */
    public $Columns;

    /**
     * @var array <p>表分区信息</p>
     */
    public $Partitions;

    /**
     * @var array <p>表属性信息</p>
     */
    public $Properties;

    /**
     * @var array <p>V2 upsert表 upsert键</p>
     */
    public $UpsertKeys;

    /**
     * @param TableBaseInfo $TableBaseInfo <p>表基本信息</p>
     * @param array $Columns <p>表字段信息</p>
     * @param array $Partitions <p>表分区信息</p>
     * @param array $Properties <p>表属性信息</p>
     * @param array $UpsertKeys <p>V2 upsert表 upsert键</p>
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
        if (array_key_exists("TableBaseInfo",$param) and $param["TableBaseInfo"] !== null) {
            $this->TableBaseInfo = new TableBaseInfo();
            $this->TableBaseInfo->deserialize($param["TableBaseInfo"]);
        }

        if (array_key_exists("Columns",$param) and $param["Columns"] !== null) {
            $this->Columns = [];
            foreach ($param["Columns"] as $key => $value){
                $obj = new TColumn();
                $obj->deserialize($value);
                array_push($this->Columns, $obj);
            }
        }

        if (array_key_exists("Partitions",$param) and $param["Partitions"] !== null) {
            $this->Partitions = [];
            foreach ($param["Partitions"] as $key => $value){
                $obj = new TPartition();
                $obj->deserialize($value);
                array_push($this->Partitions, $obj);
            }
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new Property();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }

        if (array_key_exists("UpsertKeys",$param) and $param["UpsertKeys"] !== null) {
            $this->UpsertKeys = $param["UpsertKeys"];
        }
    }
}
