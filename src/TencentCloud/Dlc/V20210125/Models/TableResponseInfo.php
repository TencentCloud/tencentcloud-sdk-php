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
 * 查询表信息对象
 *
 * @method TableBaseInfo getTableBaseInfo() 获取<p>数据表基本信息。</p>
 * @method void setTableBaseInfo(TableBaseInfo $TableBaseInfo) 设置<p>数据表基本信息。</p>
 * @method array getColumns() 获取<p>数据表列信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColumns(array $Columns) 设置<p>数据表列信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getPartitions() 获取<p>数据表分块信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPartitions(array $Partitions) 设置<p>数据表分块信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLocation() 获取<p>数据存储路径。</p>
 * @method void setLocation(string $Location) 设置<p>数据存储路径。</p>
 * @method array getProperties() 获取<p>数据表属性信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProperties(array $Properties) 设置<p>数据表属性信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getModifiedTime() 获取<p>数据表更新时间, 单位: ms。</p>
 * @method void setModifiedTime(string $ModifiedTime) 设置<p>数据表更新时间, 单位: ms。</p>
 * @method string getCreateTime() 获取<p>数据表创建时间,单位: ms。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>数据表创建时间,单位: ms。</p>
 * @method string getInputFormat() 获取<p>数据格式。</p>
 * @method void setInputFormat(string $InputFormat) 设置<p>数据格式。</p>
 * @method integer getStorageSize() 获取<p>数据表存储大小（单位：Byte）</p>
 * @method void setStorageSize(integer $StorageSize) 设置<p>数据表存储大小（单位：Byte）</p>
 * @method integer getRecordCount() 获取<p>数据表行数</p>
 * @method void setRecordCount(integer $RecordCount) 设置<p>数据表行数</p>
 * @method string getMapMaterializedViewName() 获取<p>xxxx</p>
 * @method void setMapMaterializedViewName(string $MapMaterializedViewName) 设置<p>xxxx</p>
 * @method integer getHeatValue() 获取<p>访问热点</p>
 * @method void setHeatValue(integer $HeatValue) 设置<p>访问热点</p>
 * @method string getInputFormatShort() 获取<p>InputFormat的缩写</p>
 * @method void setInputFormatShort(string $InputFormatShort) 设置<p>InputFormat的缩写</p>
 */
class TableResponseInfo extends AbstractModel
{
    /**
     * @var TableBaseInfo <p>数据表基本信息。</p>
     */
    public $TableBaseInfo;

    /**
     * @var array <p>数据表列信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Columns;

    /**
     * @var array <p>数据表分块信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Partitions;

    /**
     * @var string <p>数据存储路径。</p>
     */
    public $Location;

    /**
     * @var array <p>数据表属性信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Properties;

    /**
     * @var string <p>数据表更新时间, 单位: ms。</p>
     */
    public $ModifiedTime;

    /**
     * @var string <p>数据表创建时间,单位: ms。</p>
     */
    public $CreateTime;

    /**
     * @var string <p>数据格式。</p>
     */
    public $InputFormat;

    /**
     * @var integer <p>数据表存储大小（单位：Byte）</p>
     */
    public $StorageSize;

    /**
     * @var integer <p>数据表行数</p>
     */
    public $RecordCount;

    /**
     * @var string <p>xxxx</p>
     */
    public $MapMaterializedViewName;

    /**
     * @var integer <p>访问热点</p>
     */
    public $HeatValue;

    /**
     * @var string <p>InputFormat的缩写</p>
     */
    public $InputFormatShort;

    /**
     * @param TableBaseInfo $TableBaseInfo <p>数据表基本信息。</p>
     * @param array $Columns <p>数据表列信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Partitions <p>数据表分块信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Location <p>数据存储路径。</p>
     * @param array $Properties <p>数据表属性信息。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ModifiedTime <p>数据表更新时间, 单位: ms。</p>
     * @param string $CreateTime <p>数据表创建时间,单位: ms。</p>
     * @param string $InputFormat <p>数据格式。</p>
     * @param integer $StorageSize <p>数据表存储大小（单位：Byte）</p>
     * @param integer $RecordCount <p>数据表行数</p>
     * @param string $MapMaterializedViewName <p>xxxx</p>
     * @param integer $HeatValue <p>访问热点</p>
     * @param string $InputFormatShort <p>InputFormat的缩写</p>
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
                $obj = new Column();
                $obj->deserialize($value);
                array_push($this->Columns, $obj);
            }
        }

        if (array_key_exists("Partitions",$param) and $param["Partitions"] !== null) {
            $this->Partitions = [];
            foreach ($param["Partitions"] as $key => $value){
                $obj = new Partition();
                $obj->deserialize($value);
                array_push($this->Partitions, $obj);
            }
        }

        if (array_key_exists("Location",$param) and $param["Location"] !== null) {
            $this->Location = $param["Location"];
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new Property();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }

        if (array_key_exists("ModifiedTime",$param) and $param["ModifiedTime"] !== null) {
            $this->ModifiedTime = $param["ModifiedTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("InputFormat",$param) and $param["InputFormat"] !== null) {
            $this->InputFormat = $param["InputFormat"];
        }

        if (array_key_exists("StorageSize",$param) and $param["StorageSize"] !== null) {
            $this->StorageSize = $param["StorageSize"];
        }

        if (array_key_exists("RecordCount",$param) and $param["RecordCount"] !== null) {
            $this->RecordCount = $param["RecordCount"];
        }

        if (array_key_exists("MapMaterializedViewName",$param) and $param["MapMaterializedViewName"] !== null) {
            $this->MapMaterializedViewName = $param["MapMaterializedViewName"];
        }

        if (array_key_exists("HeatValue",$param) and $param["HeatValue"] !== null) {
            $this->HeatValue = $param["HeatValue"];
        }

        if (array_key_exists("InputFormatShort",$param) and $param["InputFormatShort"] !== null) {
            $this->InputFormatShort = $param["InputFormatShort"];
        }
    }
}
