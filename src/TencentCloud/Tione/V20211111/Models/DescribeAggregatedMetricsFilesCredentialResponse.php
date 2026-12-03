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
 * DescribeAggregatedMetricsFilesCredential返回参数结构体
 *
 * @method string getTempFolder() 获取临时COS目录
 * @method void setTempFolder(string $TempFolder) 设置临时COS目录
 * @method string getTempBucket() 获取临时COS桶
 * @method void setTempBucket(string $TempBucket) 设置临时COS桶
 * @method EvaluationCOSCredential getTempCosCredential() 获取临时COS凭证
 * @method void setTempCosCredential(EvaluationCOSCredential $TempCosCredential) 设置临时COS凭证
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAggregatedMetricsFilesCredentialResponse extends AbstractModel
{
    /**
     * @var string 临时COS目录
     */
    public $TempFolder;

    /**
     * @var string 临时COS桶
     */
    public $TempBucket;

    /**
     * @var EvaluationCOSCredential 临时COS凭证
     */
    public $TempCosCredential;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $TempFolder 临时COS目录
     * @param string $TempBucket 临时COS桶
     * @param EvaluationCOSCredential $TempCosCredential 临时COS凭证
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
        if (array_key_exists("TempFolder",$param) and $param["TempFolder"] !== null) {
            $this->TempFolder = $param["TempFolder"];
        }

        if (array_key_exists("TempBucket",$param) and $param["TempBucket"] !== null) {
            $this->TempBucket = $param["TempBucket"];
        }

        if (array_key_exists("TempCosCredential",$param) and $param["TempCosCredential"] !== null) {
            $this->TempCosCredential = new EvaluationCOSCredential();
            $this->TempCosCredential->deserialize($param["TempCosCredential"]);
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
