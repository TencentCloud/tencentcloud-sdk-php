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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * FeatureLookup
 *
 * @method string getTableName() 获取特征表全名（必填，三段式：catalog.schema.table_name），可通过 ListCatalogs、ListSchemas、ListTables 接口获取
 * @method void setTableName(string $TableName) 设置特征表全名（必填，三段式：catalog.schema.table_name），可通过 ListCatalogs、ListSchemas、ListTables 接口获取
 * @method array getLookupKey() 获取关联键（必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；事实表中用于 join 特征表 primary key 的列名；事实表与特征表 PK 列名一致时填一个，不一致时数量需与特征表 PK 一致
 * @method void setLookupKey(array $LookupKey) 设置关联键（必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；事实表中用于 join 特征表 primary key 的列名；事实表与特征表 PK 列名一致时填一个，不一致时数量需与特征表 PK 一致
 * @method string getTimestampLookupKey() 获取时间戳关联键（可选，TimeSeries 特征表 / point-in-time join 时必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；时序预测场景下若不指定，运行时默认使用事实表的 TimestampColumn
 * @method void setTimestampLookupKey(string $TimestampLookupKey) 设置时间戳关联键（可选，TimeSeries 特征表 / point-in-time join 时必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；时序预测场景下若不指定，运行时默认使用事实表的 TimestampColumn
 * @method array getFeatureNames() 获取特征列名列表，列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
 * @method void setFeatureNames(array $FeatureNames) 设置特征列名列表，列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
 */
class FeatureLookup extends AbstractModel
{
    /**
     * @var string 特征表全名（必填，三段式：catalog.schema.table_name），可通过 ListCatalogs、ListSchemas、ListTables 接口获取
     */
    public $TableName;

    /**
     * @var array 关联键（必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；事实表中用于 join 特征表 primary key 的列名；事实表与特征表 PK 列名一致时填一个，不一致时数量需与特征表 PK 一致
     */
    public $LookupKey;

    /**
     * @var string 时间戳关联键（可选，TimeSeries 特征表 / point-in-time join 时必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；时序预测场景下若不指定，运行时默认使用事实表的 TimestampColumn
     */
    public $TimestampLookupKey;

    /**
     * @var array 特征列名列表，列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
     */
    public $FeatureNames;

    /**
     * @param string $TableName 特征表全名（必填，三段式：catalog.schema.table_name），可通过 ListCatalogs、ListSchemas、ListTables 接口获取
     * @param array $LookupKey 关联键（必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；事实表中用于 join 特征表 primary key 的列名；事实表与特征表 PK 列名一致时填一个，不一致时数量需与特征表 PK 一致
     * @param string $TimestampLookupKey 时间戳关联键（可选，TimeSeries 特征表 / point-in-time join 时必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；时序预测场景下若不指定，运行时默认使用事实表的 TimestampColumn
     * @param array $FeatureNames 特征列名列表，列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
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
        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("LookupKey",$param) and $param["LookupKey"] !== null) {
            $this->LookupKey = $param["LookupKey"];
        }

        if (array_key_exists("TimestampLookupKey",$param) and $param["TimestampLookupKey"] !== null) {
            $this->TimestampLookupKey = $param["TimestampLookupKey"];
        }

        if (array_key_exists("FeatureNames",$param) and $param["FeatureNames"] !== null) {
            $this->FeatureNames = $param["FeatureNames"];
        }
    }
}
