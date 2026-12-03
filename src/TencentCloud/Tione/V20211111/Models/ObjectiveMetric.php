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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ObjectiveMetric
 *
 * @method string getDatasetFilepath() 获取数据集文件路径
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasetFilepath(string $DatasetFilepath) 设置数据集文件路径
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取指标名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置指标名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getValue() 获取指标值
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setValue(float $Value) 设置指标值
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEvaluationSuite() 获取客观评测集
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEvaluationSuite(string $EvaluationSuite) 设置客观评测集
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUnit() 获取指标单位
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUnit(string $Unit) 设置指标单位
注意：此字段可能返回 null，表示取不到有效值。
 */
class ObjectiveMetric extends AbstractModel
{
    /**
     * @var string 数据集文件路径
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasetFilepath;

    /**
     * @var string 指标名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var float 指标值
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Value;

    /**
     * @var string 客观评测集
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EvaluationSuite;

    /**
     * @var string 指标单位
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Unit;

    /**
     * @param string $DatasetFilepath 数据集文件路径
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name 指标名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Value 指标值
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EvaluationSuite 客观评测集
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Unit 指标单位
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
        if (array_key_exists("DatasetFilepath",$param) and $param["DatasetFilepath"] !== null) {
            $this->DatasetFilepath = $param["DatasetFilepath"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("EvaluationSuite",$param) and $param["EvaluationSuite"] !== null) {
            $this->EvaluationSuite = $param["EvaluationSuite"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }
    }
}
