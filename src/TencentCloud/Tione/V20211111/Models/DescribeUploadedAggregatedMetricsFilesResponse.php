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
 * DescribeUploadedAggregatedMetricsFiles返回参数结构体
 *
 * @method EvaluationFile getJudgeConfig() 获取打分配置文件
 * @method void setJudgeConfig(EvaluationFile $JudgeConfig) 设置打分配置文件
 * @method array getRelated() 获取其他文件
 * @method void setRelated(array $Related) 设置其他文件
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeUploadedAggregatedMetricsFilesResponse extends AbstractModel
{
    /**
     * @var EvaluationFile 打分配置文件
     */
    public $JudgeConfig;

    /**
     * @var array 其他文件
     */
    public $Related;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param EvaluationFile $JudgeConfig 打分配置文件
     * @param array $Related 其他文件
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
        if (array_key_exists("JudgeConfig",$param) and $param["JudgeConfig"] !== null) {
            $this->JudgeConfig = new EvaluationFile();
            $this->JudgeConfig->deserialize($param["JudgeConfig"]);
        }

        if (array_key_exists("Related",$param) and $param["Related"] !== null) {
            $this->Related = [];
            foreach ($param["Related"] as $key => $value){
                $obj = new EvaluationFile();
                $obj->deserialize($value);
                array_push($this->Related, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
