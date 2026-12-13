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
namespace TencentCloud\Cloudhsm\V20191112\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyVsmAttributes请求参数结构体
 *
 * @method string getResourceId() 获取<p>资源Id</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源Id</p>
 * @method array getType() 获取<p>UpdateResourceName-修改资源名称,<br>UpdateSgIds-修改安全组名称,<br>UpdateNetWork-修改网络,<br>Default-默认不修改</p>
 * @method void setType(array $Type) 设置<p>UpdateResourceName-修改资源名称,<br>UpdateSgIds-修改安全组名称,<br>UpdateNetWork-修改网络,<br>Default-默认不修改</p>
 * @method string getResourceName() 获取<p>资源名称</p>
 * @method void setResourceName(string $ResourceName) 设置<p>资源名称</p>
 * @method array getSgIds() 获取<p>安全组Id，可通过查询安全组列表接口或安全组控制台获取。</p>
 * @method void setSgIds(array $SgIds) 设置<p>安全组Id，可通过查询安全组列表接口或安全组控制台获取。</p>
 * @method string getVpcId() 获取<p>VpcId，可通过查询私有网络列表接口获取或在VPC控制台查看。</p>
 * @method void setVpcId(string $VpcId) 设置<p>VpcId，可通过查询私有网络列表接口获取或在VPC控制台查看。</p>
 * @method string getSubnetId() 获取<p>子网Id，通过查询子网列表接口获取或在子网控制台查看。</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网Id，通过查询子网列表接口获取或在子网控制台查看。</p>
 * @method integer getAlarmStatus() 获取<p>告警开关，0表示关闭告警，1表示启用告警</p>
 * @method void setAlarmStatus(integer $AlarmStatus) 设置<p>告警开关，0表示关闭告警，1表示启用告警</p>
 */
class ModifyVsmAttributesRequest extends AbstractModel
{
    /**
     * @var string <p>资源Id</p>
     */
    public $ResourceId;

    /**
     * @var array <p>UpdateResourceName-修改资源名称,<br>UpdateSgIds-修改安全组名称,<br>UpdateNetWork-修改网络,<br>Default-默认不修改</p>
     */
    public $Type;

    /**
     * @var string <p>资源名称</p>
     */
    public $ResourceName;

    /**
     * @var array <p>安全组Id，可通过查询安全组列表接口或安全组控制台获取。</p>
     */
    public $SgIds;

    /**
     * @var string <p>VpcId，可通过查询私有网络列表接口获取或在VPC控制台查看。</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网Id，通过查询子网列表接口获取或在子网控制台查看。</p>
     */
    public $SubnetId;

    /**
     * @var integer <p>告警开关，0表示关闭告警，1表示启用告警</p>
     */
    public $AlarmStatus;

    /**
     * @param string $ResourceId <p>资源Id</p>
     * @param array $Type <p>UpdateResourceName-修改资源名称,<br>UpdateSgIds-修改安全组名称,<br>UpdateNetWork-修改网络,<br>Default-默认不修改</p>
     * @param string $ResourceName <p>资源名称</p>
     * @param array $SgIds <p>安全组Id，可通过查询安全组列表接口或安全组控制台获取。</p>
     * @param string $VpcId <p>VpcId，可通过查询私有网络列表接口获取或在VPC控制台查看。</p>
     * @param string $SubnetId <p>子网Id，通过查询子网列表接口获取或在子网控制台查看。</p>
     * @param integer $AlarmStatus <p>告警开关，0表示关闭告警，1表示启用告警</p>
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
        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("SgIds",$param) and $param["SgIds"] !== null) {
            $this->SgIds = $param["SgIds"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("AlarmStatus",$param) and $param["AlarmStatus"] !== null) {
            $this->AlarmStatus = $param["AlarmStatus"];
        }
    }
}
