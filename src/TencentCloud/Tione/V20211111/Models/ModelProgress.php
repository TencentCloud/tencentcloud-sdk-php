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
 * ModelProgress
 *
 * @method EvalModel getModel() 获取模型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModel(EvalModel $Model) 设置模型
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getScoredCount() 获取已标注数量
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScoredCount(integer $ScoredCount) 设置已标注数量
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTotalCount() 获取总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTotalCount(integer $TotalCount) 设置总数
注意：此字段可能返回 null，表示取不到有效值。
 * @method float getScore() 获取人工标注得分
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScore(float $Score) 设置人工标注得分
注意：此字段可能返回 null，表示取不到有效值。
 */
class ModelProgress extends AbstractModel
{
    /**
     * @var EvalModel 模型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Model;

    /**
     * @var integer 已标注数量
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ScoredCount;

    /**
     * @var integer 总数
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TotalCount;

    /**
     * @var float 人工标注得分
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Score;

    /**
     * @param EvalModel $Model 模型
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ScoredCount 已标注数量
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TotalCount 总数
注意：此字段可能返回 null，表示取不到有效值。
     * @param float $Score 人工标注得分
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
        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = new EvalModel();
            $this->Model->deserialize($param["Model"]);
        }

        if (array_key_exists("ScoredCount",$param) and $param["ScoredCount"] !== null) {
            $this->ScoredCount = $param["ScoredCount"];
        }

        if (array_key_exists("TotalCount",$param) and $param["TotalCount"] !== null) {
            $this->TotalCount = $param["TotalCount"];
        }

        if (array_key_exists("Score",$param) and $param["Score"] !== null) {
            $this->Score = $param["Score"];
        }
    }
}
