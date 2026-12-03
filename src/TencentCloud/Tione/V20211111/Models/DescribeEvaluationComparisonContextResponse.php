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
 * DescribeEvaluationComparisonContext返回参数结构体
 *
 * @method array getModelTemplates() 获取各模型身份关联的评测模板清单
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModelTemplates(array $ModelTemplates) 设置各模型身份关联的评测模板清单
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTaskGroups() 获取按模型身份、评测类别和评测模板划分的对比分组
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTaskGroups(array $TaskGroups) 设置按模型身份、评测类别和评测模板划分的对比分组
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getEvaluationSets() 获取评测项选项，只针对各分组的 CurrentTask 计算 按评测类别分组返回，QUALITY 在前、EFFICIENCY 在后，组内共同评测项置顶
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEvaluationSets(array $EvaluationSets) 设置评测项选项，只针对各分组的 CurrentTask 计算 按评测类别分组返回，QUALITY 在前、EFFICIENCY 在后，组内共同评测项置顶
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeEvaluationComparisonContextResponse extends AbstractModel
{
    /**
     * @var array 各模型身份关联的评测模板清单
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModelTemplates;

    /**
     * @var array 按模型身份、评测类别和评测模板划分的对比分组
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TaskGroups;

    /**
     * @var array 评测项选项，只针对各分组的 CurrentTask 计算 按评测类别分组返回，QUALITY 在前、EFFICIENCY 在后，组内共同评测项置顶
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EvaluationSets;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $ModelTemplates 各模型身份关联的评测模板清单
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TaskGroups 按模型身份、评测类别和评测模板划分的对比分组
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $EvaluationSets 评测项选项，只针对各分组的 CurrentTask 计算 按评测类别分组返回，QUALITY 在前、EFFICIENCY 在后，组内共同评测项置顶
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("ModelTemplates",$param) and $param["ModelTemplates"] !== null) {
            $this->ModelTemplates = [];
            foreach ($param["ModelTemplates"] as $key => $value){
                $obj = new ComparisonModelTemplates();
                $obj->deserialize($value);
                array_push($this->ModelTemplates, $obj);
            }
        }

        if (array_key_exists("TaskGroups",$param) and $param["TaskGroups"] !== null) {
            $this->TaskGroups = [];
            foreach ($param["TaskGroups"] as $key => $value){
                $obj = new ComparisonTaskGroup();
                $obj->deserialize($value);
                array_push($this->TaskGroups, $obj);
            }
        }

        if (array_key_exists("EvaluationSets",$param) and $param["EvaluationSets"] !== null) {
            $this->EvaluationSets = [];
            foreach ($param["EvaluationSets"] as $key => $value){
                $obj = new ComparisonEvaluationSetOption();
                $obj->deserialize($value);
                array_push($this->EvaluationSets, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
