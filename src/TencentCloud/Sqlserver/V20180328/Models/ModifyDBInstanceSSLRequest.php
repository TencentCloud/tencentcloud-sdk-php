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
namespace TencentCloud\Sqlserver\V20180328\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyDBInstanceSSL请求参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method string getType() 获取<p>操作类型。enable-开启SSL，disable-关闭SSL，renew-更新证书有效期</p>
 * @method void setType(string $Type) 设置<p>操作类型。enable-开启SSL，disable-关闭SSL，renew-更新证书有效期</p>
 * @method integer getWaitSwitch() 获取<p>操作设置。0-立即执行，1- 维护时间内执行，默认取值0。</p>
 * @method void setWaitSwitch(integer $WaitSwitch) 设置<p>操作设置。0-立即执行，1- 维护时间内执行，默认取值0。</p>
 * @method integer getIsKMS() 获取<p>是否被KMS加密保护，0-表示否，1表示被KMS保护，默认取值0</p>
 * @method void setIsKMS(integer $IsKMS) 设置<p>是否被KMS加密保护，0-表示否，1表示被KMS保护，默认取值0</p>
 * @method string getKeyId() 获取<p>IsKMS为1时必填</p>
 * @method void setKeyId(string $KeyId) 设置<p>IsKMS为1时必填</p>
 * @method string getKeyRegion() 获取<p>IsKMS为1时必填</p>
 * @method void setKeyRegion(string $KeyRegion) 设置<p>IsKMS为1时必填</p>
 */
class ModifyDBInstanceSSLRequest extends AbstractModel
{
    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var string <p>操作类型。enable-开启SSL，disable-关闭SSL，renew-更新证书有效期</p>
     */
    public $Type;

    /**
     * @var integer <p>操作设置。0-立即执行，1- 维护时间内执行，默认取值0。</p>
     */
    public $WaitSwitch;

    /**
     * @var integer <p>是否被KMS加密保护，0-表示否，1表示被KMS保护，默认取值0</p>
     */
    public $IsKMS;

    /**
     * @var string <p>IsKMS为1时必填</p>
     */
    public $KeyId;

    /**
     * @var string <p>IsKMS为1时必填</p>
     */
    public $KeyRegion;

    /**
     * @param string $InstanceId <p>实例ID</p>
     * @param string $Type <p>操作类型。enable-开启SSL，disable-关闭SSL，renew-更新证书有效期</p>
     * @param integer $WaitSwitch <p>操作设置。0-立即执行，1- 维护时间内执行，默认取值0。</p>
     * @param integer $IsKMS <p>是否被KMS加密保护，0-表示否，1表示被KMS保护，默认取值0</p>
     * @param string $KeyId <p>IsKMS为1时必填</p>
     * @param string $KeyRegion <p>IsKMS为1时必填</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("WaitSwitch",$param) and $param["WaitSwitch"] !== null) {
            $this->WaitSwitch = $param["WaitSwitch"];
        }

        if (array_key_exists("IsKMS",$param) and $param["IsKMS"] !== null) {
            $this->IsKMS = $param["IsKMS"];
        }

        if (array_key_exists("KeyId",$param) and $param["KeyId"] !== null) {
            $this->KeyId = $param["KeyId"];
        }

        if (array_key_exists("KeyRegion",$param) and $param["KeyRegion"] !== null) {
            $this->KeyRegion = $param["KeyRegion"];
        }
    }
}
