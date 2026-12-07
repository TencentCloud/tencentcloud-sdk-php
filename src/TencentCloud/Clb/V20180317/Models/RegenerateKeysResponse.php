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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * RegenerateKeys返回参数结构体
 *
 * @method array getFailedKeyIds() 获取<p>重新生成失败的Key的ID列表</p>
 * @method void setFailedKeyIds(array $FailedKeyIds) 设置<p>重新生成失败的Key的ID列表</p>
 * @method array getRegeneratedKeys() 获取<p>重新生成后的Key的信息</p>
 * @method void setRegeneratedKeys(array $RegeneratedKeys) 设置<p>重新生成后的Key的信息</p>
 * @method array getSkippedKeyIds() 获取<p>跳过的Key</p>
 * @method void setSkippedKeyIds(array $SkippedKeyIds) 设置<p>跳过的Key</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class RegenerateKeysResponse extends AbstractModel
{
    /**
     * @var array <p>重新生成失败的Key的ID列表</p>
     */
    public $FailedKeyIds;

    /**
     * @var array <p>重新生成后的Key的信息</p>
     */
    public $RegeneratedKeys;

    /**
     * @var array <p>跳过的Key</p>
     */
    public $SkippedKeyIds;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $FailedKeyIds <p>重新生成失败的Key的ID列表</p>
     * @param array $RegeneratedKeys <p>重新生成后的Key的信息</p>
     * @param array $SkippedKeyIds <p>跳过的Key</p>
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
        if (array_key_exists("FailedKeyIds",$param) and $param["FailedKeyIds"] !== null) {
            $this->FailedKeyIds = $param["FailedKeyIds"];
        }

        if (array_key_exists("RegeneratedKeys",$param) and $param["RegeneratedKeys"] !== null) {
            $this->RegeneratedKeys = [];
            foreach ($param["RegeneratedKeys"] as $key => $value){
                $obj = new RegeneratedKey();
                $obj->deserialize($value);
                array_push($this->RegeneratedKeys, $obj);
            }
        }

        if (array_key_exists("SkippedKeyIds",$param) and $param["SkippedKeyIds"] !== null) {
            $this->SkippedKeyIds = $param["SkippedKeyIds"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
