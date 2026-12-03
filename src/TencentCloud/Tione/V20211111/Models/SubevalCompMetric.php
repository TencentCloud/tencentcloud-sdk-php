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
 * 主观评测对比表格数据点
 *
 * @method string getTaskId() 获取当前数据是哪个任务评出来的（ID）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskId(string $TaskId) 设置当前数据是哪个任务评出来的（ID）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTaskName() 获取当前数据是哪个任务评出来的（任务名）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskName(string $TaskName) 设置当前数据是哪个任务评出来的（任务名）
注意：此字段可能返回 null，表示取不到有效值。
 * @method EvalModel getModel() 获取当前数据是任务的哪个模型评出来的：行名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModel(EvalModel $Model) 设置当前数据是任务的哪个模型评出来的：行名
注意：此字段可能返回 null，表示取不到有效值。
 * @method SimpleCFSConfig getDataset() 获取当前数据是任务的哪个CFS的数据集评出来的：列名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataset(SimpleCFSConfig $Dataset) 设置当前数据是任务的哪个CFS的数据集评出来的：列名
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getValue() 获取当前数据的值
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setValue(float $Value) 设置当前数据的值
注意：此字段可能返回 null，表示取不到有效值。
 */
class SubevalCompMetric extends AbstractModel
{
    /**
     * @var string 当前数据是哪个任务评出来的（ID）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskId;

    /**
     * @var string 当前数据是哪个任务评出来的（任务名）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskName;

    /**
     * @var EvalModel 当前数据是任务的哪个模型评出来的：行名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Model;

    /**
     * @var SimpleCFSConfig 当前数据是任务的哪个CFS的数据集评出来的：列名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Dataset;

    /**
     * @var float 当前数据的值
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Value;

    /**
     * @param string $TaskId 当前数据是哪个任务评出来的（ID）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TaskName 当前数据是哪个任务评出来的（任务名）
注意：此字段可能返回 null，表示取不到有效值。
     * @param EvalModel $Model 当前数据是任务的哪个模型评出来的：行名
注意：此字段可能返回 null，表示取不到有效值。
     * @param SimpleCFSConfig $Dataset 当前数据是任务的哪个CFS的数据集评出来的：列名
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Value 当前数据的值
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("TaskName",$param) and $param["TaskName"] !== null) {
            $this->TaskName = $param["TaskName"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new EvalModel();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("Dataset",$param) and $param["Dataset"] !== null) {
            $this->Dataset = new SimpleCFSConfig();
            $this->Dataset->deserialize($param["Dataset"]);
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }
    }
}
