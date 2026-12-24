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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeLogAnalysisAccessConfig返回参数结构体
 *
 * @method integer getActiveVersion() 获取<p>LogAccessList 的日志格式版本。多成员时取第一个成员</p>枚举值：1：老版2：新版
 * @method void setActiveVersion(integer $ActiveVersion) 设置<p>LogAccessList 的日志格式版本。多成员时取第一个成员</p>枚举值：1：老版2：新版
 * @method array getConfigLogAccessList() 获取<p>存储页、投递页使用的当前可配置产品，结构同 LogAccessList。按成员合并：先取 LogAccessList，再补上 V1LogAccessList 里尚未出现的产品（V2 上即主机、容器等）。同一产品以 LogAccessList 整条为准，不并入老版历史分组。V1 账号与 LogAccessList 相同</p>
 * @method void setConfigLogAccessList(array $ConfigLogAccessList) 设置<p>存储页、投递页使用的当前可配置产品，结构同 LogAccessList。按成员合并：先取 LogAccessList，再补上 V1LogAccessList 里尚未出现的产品（V2 上即主机、容器等）。同一产品以 LogAccessList 整条为准，不并入老版历史分组。V1 账号与 LogAccessList 相同</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeLogAnalysisAccessConfigResponse extends AbstractModel
{
    /**
     * @var integer <p>LogAccessList 的日志格式版本。多成员时取第一个成员</p>枚举值：1：老版2：新版
     */
    public $ActiveVersion;

    /**
     * @var array <p>存储页、投递页使用的当前可配置产品，结构同 LogAccessList。按成员合并：先取 LogAccessList，再补上 V1LogAccessList 里尚未出现的产品（V2 上即主机、容器等）。同一产品以 LogAccessList 整条为准，不并入老版历史分组。V1 账号与 LogAccessList 相同</p>
     */
    public $ConfigLogAccessList;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $ActiveVersion <p>LogAccessList 的日志格式版本。多成员时取第一个成员</p>枚举值：1：老版2：新版
     * @param array $ConfigLogAccessList <p>存储页、投递页使用的当前可配置产品，结构同 LogAccessList。按成员合并：先取 LogAccessList，再补上 V1LogAccessList 里尚未出现的产品（V2 上即主机、容器等）。同一产品以 LogAccessList 整条为准，不并入老版历史分组。V1 账号与 LogAccessList 相同</p>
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
        if (array_key_exists("ActiveVersion",$param) and $param["ActiveVersion"] !== null) {
            $this->ActiveVersion = $param["ActiveVersion"];
        }

        if (array_key_exists("ConfigLogAccessList",$param) and $param["ConfigLogAccessList"] !== null) {
            $this->ConfigLogAccessList = [];
            foreach ($param["ConfigLogAccessList"] as $key => $value){
                $obj = new LogAccessSourceEntry();
                $obj->deserialize($value);
                array_push($this->ConfigLogAccessList, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
