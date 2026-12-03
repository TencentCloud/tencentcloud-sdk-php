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
 * DescribeComparisonResults返回参数结构体
 *
 * @method array getObjevalCompResults() 获取客观评测对比结果
 * @method void setObjevalCompResults(array $ObjevalCompResults) 设置客观评测对比结果
 * @method array getSubevalCompResults() 获取主观评测对比结果
 * @method void setSubevalCompResults(array $SubevalCompResults) 设置主观评测对比结果
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeComparisonResultsResponse extends AbstractModel
{
    /**
     * @var array 客观评测对比结果
     */
    public $ObjevalCompResults;

    /**
     * @var array 主观评测对比结果
     */
    public $SubevalCompResults;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $ObjevalCompResults 客观评测对比结果
     * @param array $SubevalCompResults 主观评测对比结果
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
        if (array_key_exists("ObjevalCompResults",$param) and $param["ObjevalCompResults"] !== null) {
            $this->ObjevalCompResults = [];
            foreach ($param["ObjevalCompResults"] as $key => $value){
                $obj = new ObjevalCompResult();
                $obj->deserialize($value);
                array_push($this->ObjevalCompResults, $obj);
            }
        }

        if (array_key_exists("SubevalCompResults",$param) and $param["SubevalCompResults"] !== null) {
            $this->SubevalCompResults = [];
            foreach ($param["SubevalCompResults"] as $key => $value){
                $obj = new SubevalCompResult();
                $obj->deserialize($value);
                array_push($this->SubevalCompResults, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
