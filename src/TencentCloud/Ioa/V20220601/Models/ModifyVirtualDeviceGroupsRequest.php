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
namespace TencentCloud\Ioa\V20220601\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyVirtualDeviceGroups请求参数结构体
 *
 * @method array getDeviceList() 获取必填，操作的设备列表数据
 * @method void setDeviceList(array $DeviceList) 设置必填，操作的设备列表数据
 * @method string getDomainInstanceId() 获取<p>管理域ID，用于表示管理员当前所处的管辖范围。若企业未进行管理域的划分，可直接传入根域&quot;1&quot;，此时表示针对当前企业的全部设备和账号进行接口CRUD。若企业配置了管理域划分，可结合当前管理员有权限管辖的域，传入对应的域 ID，域 ID 对应数值在页面「系统通用设置」-「管理员及权限」-「管理域列表」-“域ID”列</p>
 * @method void setDomainInstanceId(string $DomainInstanceId) 设置<p>管理域ID，用于表示管理员当前所处的管辖范围。若企业未进行管理域的划分，可直接传入根域&quot;1&quot;，此时表示针对当前企业的全部设备和账号进行接口CRUD。若企业配置了管理域划分，可结合当前管理员有权限管辖的域，传入对应的域 ID，域 ID 对应数值在页面「系统通用设置」-「管理员及权限」-「管理域列表」-“域ID”列</p>
 * @method integer getDeviceVirtualGroupId() 获取添加到的终端自定义分组id。和DeviceVirtualGroupIds互斥，必填其一，优先使用本参数
 * @method void setDeviceVirtualGroupId(integer $DeviceVirtualGroupId) 设置添加到的终端自定义分组id。和DeviceVirtualGroupIds互斥，必填其一，优先使用本参数
 * @method array getDeviceVirtualGroupIds() 获取要添加的终端自定义分组id列表
 * @method void setDeviceVirtualGroupIds(array $DeviceVirtualGroupIds) 设置要添加的终端自定义分组id列表
 * @method integer getOsType() 获取系统类型（0: win，1：linux，2: mac，4：android，5：ios，-1：全系统（SaaS一体化版本） ； 不传默认为0）(只支持32位)
 * @method void setOsType(integer $OsType) 设置系统类型（0: win，1：linux，2: mac，4：android，5：ios，-1：全系统（SaaS一体化版本） ； 不传默认为0）(只支持32位)
 */
class ModifyVirtualDeviceGroupsRequest extends AbstractModel
{
    /**
     * @var array 必填，操作的设备列表数据
     */
    public $DeviceList;

    /**
     * @var string <p>管理域ID，用于表示管理员当前所处的管辖范围。若企业未进行管理域的划分，可直接传入根域&quot;1&quot;，此时表示针对当前企业的全部设备和账号进行接口CRUD。若企业配置了管理域划分，可结合当前管理员有权限管辖的域，传入对应的域 ID，域 ID 对应数值在页面「系统通用设置」-「管理员及权限」-「管理域列表」-“域ID”列</p>
     */
    public $DomainInstanceId;

    /**
     * @var integer 添加到的终端自定义分组id。和DeviceVirtualGroupIds互斥，必填其一，优先使用本参数
     */
    public $DeviceVirtualGroupId;

    /**
     * @var array 要添加的终端自定义分组id列表
     */
    public $DeviceVirtualGroupIds;

    /**
     * @var integer 系统类型（0: win，1：linux，2: mac，4：android，5：ios，-1：全系统（SaaS一体化版本） ； 不传默认为0）(只支持32位)
     */
    public $OsType;

    /**
     * @param array $DeviceList 必填，操作的设备列表数据
     * @param string $DomainInstanceId <p>管理域ID，用于表示管理员当前所处的管辖范围。若企业未进行管理域的划分，可直接传入根域&quot;1&quot;，此时表示针对当前企业的全部设备和账号进行接口CRUD。若企业配置了管理域划分，可结合当前管理员有权限管辖的域，传入对应的域 ID，域 ID 对应数值在页面「系统通用设置」-「管理员及权限」-「管理域列表」-“域ID”列</p>
     * @param integer $DeviceVirtualGroupId 添加到的终端自定义分组id。和DeviceVirtualGroupIds互斥，必填其一，优先使用本参数
     * @param array $DeviceVirtualGroupIds 要添加的终端自定义分组id列表
     * @param integer $OsType 系统类型（0: win，1：linux，2: mac，4：android，5：ios，-1：全系统（SaaS一体化版本） ； 不传默认为0）(只支持32位)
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
        if (array_key_exists("DeviceList",$param) and $param["DeviceList"] !== null) {
            $this->DeviceList = [];
            foreach ($param["DeviceList"] as $key => $value){
                $obj = new ModifyVirtualDeviceGroupsReqItem();
                $obj->deserialize($value);
                array_push($this->DeviceList, $obj);
            }
        }

        if (array_key_exists("DomainInstanceId",$param) and $param["DomainInstanceId"] !== null) {
            $this->DomainInstanceId = $param["DomainInstanceId"];
        }

        if (array_key_exists("DeviceVirtualGroupId",$param) and $param["DeviceVirtualGroupId"] !== null) {
            $this->DeviceVirtualGroupId = $param["DeviceVirtualGroupId"];
        }

        if (array_key_exists("DeviceVirtualGroupIds",$param) and $param["DeviceVirtualGroupIds"] !== null) {
            $this->DeviceVirtualGroupIds = $param["DeviceVirtualGroupIds"];
        }

        if (array_key_exists("OsType",$param) and $param["OsType"] !== null) {
            $this->OsType = $param["OsType"];
        }
    }
}
