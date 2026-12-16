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
 * 训练数据配置
 *
 * @method string getCatalog() 获取Catalog名称（必填，三段式第一部分），可通过 ListCatalogs 接口获取（返回 Items[].Name）
 * @method void setCatalog(string $Catalog) 设置Catalog名称（必填，三段式第一部分），可通过 ListCatalogs 接口获取（返回 Items[].Name）
 * @method string getSchema() 获取Schema名称（必填，三段式第二部分），可通过 ListSchemas 接口获取（返回 Items[].Name）
 * @method void setSchema(string $Schema) 设置Schema名称（必填，三段式第二部分），可通过 ListSchemas 接口获取（返回 Items[].Name）
 * @method string getTable() 获取Table名称（必填，三段式第三部分），可通过 ListTables 接口获取（返回 Items[].Name）
 * @method void setTable(string $Table) 设置Table名称（必填，三段式第三部分），可通过 ListTables 接口获取（返回 Items[].Name）
 * @method Label getTargetLabel() 获取目标标签列（必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；分类为结果列、回归为标签列、时序预测为预测目标列
 * @method void setTargetLabel(Label $TargetLabel) 设置目标标签列（必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；分类为结果列、回归为标签列、时序预测为预测目标列
 * @method array getDiscardedLabels() 获取忽略的列（可选），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
 * @method void setDiscardedLabels(array $DiscardedLabels) 设置忽略的列（可选），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
 * @method Label getPredictionLabel() 获取时序预测 时间列（可选，仅预测类型需要），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
 * @method void setPredictionLabel(Label $PredictionLabel) 设置时序预测 时间列（可选，仅预测类型需要），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
 * @method string getEvaluationInterval() 获取时间间隔单位
 * @method void setEvaluationInterval(string $EvaluationInterval) 设置时间间隔单位
 * @method integer getForecastHorizon() 获取时序步长
 * @method void setForecastHorizon(integer $ForecastHorizon) 设置时序步长
 * @method string getStorageCatalog() 获取结果集Catalog名称（可选，三段式第一部分），可通过 ListCatalogs 接口获取（返回 Items[].Name）
 * @method void setStorageCatalog(string $StorageCatalog) 设置结果集Catalog名称（可选，三段式第一部分），可通过 ListCatalogs 接口获取（返回 Items[].Name）
 * @method string getStorageSchema() 获取结果集Schema名称（可选，三段式第二部分），可通过 ListSchemas 接口获取（返回 Items[].Name）
 * @method void setStorageSchema(string $StorageSchema) 设置结果集Schema名称（可选，三段式第二部分），可通过 ListSchemas 接口获取（返回 Items[].Name）
 * @method string getStorageTable() 获取结果集Table名称（可选，三段式第三部分），可通过 ListTables 接口获取（返回 Items[].Name）
 * @method void setStorageTable(string $StorageTable) 设置结果集Table名称（可选，三段式第三部分），可通过 ListTables 接口获取（返回 Items[].Name）
 * @method array getSelectedLabels() 获取选中的列（可选），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
 * @method void setSelectedLabels(array $SelectedLabels) 设置选中的列（可选），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
 * @method array getFeatureLookup() 获取特征查找配置
 * @method void setFeatureLookup(array $FeatureLookup) 设置特征查找配置
 */
class TrainingData extends AbstractModel
{
    /**
     * @var string Catalog名称（必填，三段式第一部分），可通过 ListCatalogs 接口获取（返回 Items[].Name）
     */
    public $Catalog;

    /**
     * @var string Schema名称（必填，三段式第二部分），可通过 ListSchemas 接口获取（返回 Items[].Name）
     */
    public $Schema;

    /**
     * @var string Table名称（必填，三段式第三部分），可通过 ListTables 接口获取（返回 Items[].Name）
     */
    public $Table;

    /**
     * @var Label 目标标签列（必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；分类为结果列、回归为标签列、时序预测为预测目标列
     */
    public $TargetLabel;

    /**
     * @var array 忽略的列（可选），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
     */
    public $DiscardedLabels;

    /**
     * @var Label 时序预测 时间列（可选，仅预测类型需要），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
     */
    public $PredictionLabel;

    /**
     * @var string 时间间隔单位
     */
    public $EvaluationInterval;

    /**
     * @var integer 时序步长
     */
    public $ForecastHorizon;

    /**
     * @var string 结果集Catalog名称（可选，三段式第一部分），可通过 ListCatalogs 接口获取（返回 Items[].Name）
     */
    public $StorageCatalog;

    /**
     * @var string 结果集Schema名称（可选，三段式第二部分），可通过 ListSchemas 接口获取（返回 Items[].Name）
     */
    public $StorageSchema;

    /**
     * @var string 结果集Table名称（可选，三段式第三部分），可通过 ListTables 接口获取（返回 Items[].Name）
     */
    public $StorageTable;

    /**
     * @var array 选中的列（可选），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
     */
    public $SelectedLabels;

    /**
     * @var array 特征查找配置
     */
    public $FeatureLookup;

    /**
     * @param string $Catalog Catalog名称（必填，三段式第一部分），可通过 ListCatalogs 接口获取（返回 Items[].Name）
     * @param string $Schema Schema名称（必填，三段式第二部分），可通过 ListSchemas 接口获取（返回 Items[].Name）
     * @param string $Table Table名称（必填，三段式第三部分），可通过 ListTables 接口获取（返回 Items[].Name）
     * @param Label $TargetLabel 目标标签列（必填），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）；分类为结果列、回归为标签列、时序预测为预测目标列
     * @param array $DiscardedLabels 忽略的列（可选），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
     * @param Label $PredictionLabel 时序预测 时间列（可选，仅预测类型需要），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
     * @param string $EvaluationInterval 时间间隔单位
     * @param integer $ForecastHorizon 时序步长
     * @param string $StorageCatalog 结果集Catalog名称（可选，三段式第一部分），可通过 ListCatalogs 接口获取（返回 Items[].Name）
     * @param string $StorageSchema 结果集Schema名称（可选，三段式第二部分），可通过 ListSchemas 接口获取（返回 Items[].Name）
     * @param string $StorageTable 结果集Table名称（可选，三段式第三部分），可通过 ListTables 接口获取（返回 Items[].Name）
     * @param array $SelectedLabels 选中的列（可选），列名可通过 GetTable 接口获取（返回 Table.Columns[].Name）
     * @param array $FeatureLookup 特征查找配置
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
        if (array_key_exists("Catalog",$param) and $param["Catalog"] !== null) {
            $this->Catalog = $param["Catalog"];
        }

        if (array_key_exists("Schema",$param) and $param["Schema"] !== null) {
            $this->Schema = $param["Schema"];
        }

        if (array_key_exists("Table",$param) and $param["Table"] !== null) {
            $this->Table = $param["Table"];
        }

        if (array_key_exists("TargetLabel",$param) and $param["TargetLabel"] !== null) {
            $this->TargetLabel = new Label();
            $this->TargetLabel->deserialize($param["TargetLabel"]);
        }

        if (array_key_exists("DiscardedLabels",$param) and $param["DiscardedLabels"] !== null) {
            $this->DiscardedLabels = [];
            foreach ($param["DiscardedLabels"] as $key => $value){
                $obj = new Label();
                $obj->deserialize($value);
                array_push($this->DiscardedLabels, $obj);
            }
        }

        if (array_key_exists("PredictionLabel",$param) and $param["PredictionLabel"] !== null) {
            $this->PredictionLabel = new Label();
            $this->PredictionLabel->deserialize($param["PredictionLabel"]);
        }

        if (array_key_exists("EvaluationInterval",$param) and $param["EvaluationInterval"] !== null) {
            $this->EvaluationInterval = $param["EvaluationInterval"];
        }

        if (array_key_exists("ForecastHorizon",$param) and $param["ForecastHorizon"] !== null) {
            $this->ForecastHorizon = $param["ForecastHorizon"];
        }

        if (array_key_exists("StorageCatalog",$param) and $param["StorageCatalog"] !== null) {
            $this->StorageCatalog = $param["StorageCatalog"];
        }

        if (array_key_exists("StorageSchema",$param) and $param["StorageSchema"] !== null) {
            $this->StorageSchema = $param["StorageSchema"];
        }

        if (array_key_exists("StorageTable",$param) and $param["StorageTable"] !== null) {
            $this->StorageTable = $param["StorageTable"];
        }

        if (array_key_exists("SelectedLabels",$param) and $param["SelectedLabels"] !== null) {
            $this->SelectedLabels = [];
            foreach ($param["SelectedLabels"] as $key => $value){
                $obj = new Label();
                $obj->deserialize($value);
                array_push($this->SelectedLabels, $obj);
            }
        }

        if (array_key_exists("FeatureLookup",$param) and $param["FeatureLookup"] !== null) {
            $this->FeatureLookup = [];
            foreach ($param["FeatureLookup"] as $key => $value){
                $obj = new FeatureLookup();
                $obj->deserialize($value);
                array_push($this->FeatureLookup, $obj);
            }
        }
    }
}
