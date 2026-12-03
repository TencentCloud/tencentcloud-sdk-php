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
 * DescribeScoringDetail返回参数结构体
 *
 * @method string getTaskId() 获取TaskId
 * @method void setTaskId(string $TaskId) 设置TaskId
 * @method array getFilters() 获取用户请求时的过滤器
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFilters(array $Filters) 设置用户请求时的过滤器
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDatasetProgress() 获取 此刻各数据集的打分情况
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasetProgress(array $DatasetProgress) 设置 此刻各数据集的打分情况
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getIndex() 获取返回的是第几条
 * @method void setIndex(integer $Index) 设置返回的是第几条
 * @method ScoreInfo getScoreInfo() 获取prompt、response和打分
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setScoreInfo(ScoreInfo $ScoreInfo) 设置prompt、response和打分
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTip() 获取Tip 提示
 * @method void setTip(string $Tip) 设置Tip 提示
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeScoringDetailResponse extends AbstractModel
{
    /**
     * @var string TaskId
     */
    public $TaskId;

    /**
     * @var array 用户请求时的过滤器
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Filters;

    /**
     * @var array  此刻各数据集的打分情况
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasetProgress;

    /**
     * @var integer 返回的是第几条
     */
    public $Index;

    /**
     * @var ScoreInfo prompt、response和打分
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ScoreInfo;

    /**
     * @var string Tip 提示
     */
    public $Tip;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $TaskId TaskId
     * @param array $Filters 用户请求时的过滤器
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $DatasetProgress  此刻各数据集的打分情况
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Index 返回的是第几条
     * @param ScoreInfo $ScoreInfo prompt、response和打分
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Tip Tip 提示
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("Filters",$param) and $param["Filters"] !== null) {
            $this->Filters = [];
            foreach ($param["Filters"] as $key => $value){
                $obj = new EvalFilter();
                $obj->deserialize($value);
                array_push($this->Filters, $obj);
            }
        }

        if (array_key_exists("DatasetProgress",$param) and $param["DatasetProgress"] !== null) {
            $this->DatasetProgress = [];
            foreach ($param["DatasetProgress"] as $key => $value){
                $obj = new DatasetProgress();
                $obj->deserialize($value);
                array_push($this->DatasetProgress, $obj);
            }
        }

        if (array_key_exists("Index",$param) and $param["Index"] !== null) {
            $this->Index = $param["Index"];
        }

        if (array_key_exists("ScoreInfo",$param) and $param["ScoreInfo"] !== null) {
            $this->ScoreInfo = new ScoreInfo();
            $this->ScoreInfo->deserialize($param["ScoreInfo"]);
        }

        if (array_key_exists("Tip",$param) and $param["Tip"] !== null) {
            $this->Tip = $param["Tip"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
