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
namespace TencentCloud\Mna\V20210119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * GetGroupDetail返回参数结构体
 *
 * @method GroupInfo getGroupInfo() 获取<p>分组基本信息</p>
 * @method void setGroupInfo(GroupInfo $GroupInfo) 设置<p>分组基本信息</p>
 * @method array getDeviceInfos() 获取<p>分组中设备列表</p>
 * @method void setDeviceInfos(array $DeviceInfos) 设置<p>分组中设备列表</p>
 * @method integer getLength() 获取<p>设备总记录条数</p>
 * @method void setLength(integer $Length) 设置<p>设备总记录条数</p>
 * @method integer getTotalPage() 获取<p>总页数</p>
 * @method void setTotalPage(integer $TotalPage) 设置<p>总页数</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class GetGroupDetailResponse extends AbstractModel
{
    /**
     * @var GroupInfo <p>分组基本信息</p>
     */
    public $GroupInfo;

    /**
     * @var array <p>分组中设备列表</p>
     */
    public $DeviceInfos;

    /**
     * @var integer <p>设备总记录条数</p>
     */
    public $Length;

    /**
     * @var integer <p>总页数</p>
     */
    public $TotalPage;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param GroupInfo $GroupInfo <p>分组基本信息</p>
     * @param array $DeviceInfos <p>分组中设备列表</p>
     * @param integer $Length <p>设备总记录条数</p>
     * @param integer $TotalPage <p>总页数</p>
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
        if (array_key_exists("GroupInfo",$param) and $param["GroupInfo"] !== null) {
            $this->GroupInfo = new GroupInfo();
            $this->GroupInfo->deserialize($param["GroupInfo"]);
        }

        if (array_key_exists("DeviceInfos",$param) and $param["DeviceInfos"] !== null) {
            $this->DeviceInfos = [];
            foreach ($param["DeviceInfos"] as $key => $value){
                $obj = new DeviceBaseInfo();
                $obj->deserialize($value);
                array_push($this->DeviceInfos, $obj);
            }
        }

        if (array_key_exists("Length",$param) and $param["Length"] !== null) {
            $this->Length = $param["Length"];
        }

        if (array_key_exists("TotalPage",$param) and $param["TotalPage"] !== null) {
            $this->TotalPage = $param["TotalPage"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
