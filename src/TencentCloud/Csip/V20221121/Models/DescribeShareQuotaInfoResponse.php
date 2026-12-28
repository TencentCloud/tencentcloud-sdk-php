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
 * DescribeShareQuotaInfo返回参数结构体
 *
 * @method array getList() 获取统一共享计费模块的共享信息列表，按模块枚举值升序返回，共 8 个，不包含 COS 审计。COS 审计共享请通过 ModifyCosAuditMonitorAccount 接口维护。
 * @method void setList(array $List) 设置统一共享计费模块的共享信息列表，按模块枚举值升序返回，共 8 个，不包含 COS 审计。COS 审计共享请通过 ModifyCosAuditMonitorAccount 接口维护。
 * @method array getAppInfoList() 获取目标账号集合的账号信息列表，顺序与 MemberId 转换后的 AppID 列表排序去重后的顺序一致，最多为组织成员数。
 * @method void setAppInfoList(array $AppInfoList) 设置目标账号集合的账号信息列表，顺序与 MemberId 转换后的 AppID 列表排序去重后的顺序一致，最多为组织成员数。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeShareQuotaInfoResponse extends AbstractModel
{
    /**
     * @var array 统一共享计费模块的共享信息列表，按模块枚举值升序返回，共 8 个，不包含 COS 审计。COS 审计共享请通过 ModifyCosAuditMonitorAccount 接口维护。
     */
    public $List;

    /**
     * @var array 目标账号集合的账号信息列表，顺序与 MemberId 转换后的 AppID 列表排序去重后的顺序一致，最多为组织成员数。
     */
    public $AppInfoList;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param array $List 统一共享计费模块的共享信息列表，按模块枚举值升序返回，共 8 个，不包含 COS 审计。COS 审计共享请通过 ModifyCosAuditMonitorAccount 接口维护。
     * @param array $AppInfoList 目标账号集合的账号信息列表，顺序与 MemberId 转换后的 AppID 列表排序去重后的顺序一致，最多为组织成员数。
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
        if (array_key_exists("List",$param) and $param["List"] !== null) {
            $this->List = [];
            foreach ($param["List"] as $key => $value){
                $obj = new ShareQuotaModuleInfo();
                $obj->deserialize($value);
                array_push($this->List, $obj);
            }
        }

        if (array_key_exists("AppInfoList",$param) and $param["AppInfoList"] !== null) {
            $this->AppInfoList = [];
            foreach ($param["AppInfoList"] as $key => $value){
                $obj = new ShareQuotaAppInfo();
                $obj->deserialize($value);
                array_push($this->AppInfoList, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
