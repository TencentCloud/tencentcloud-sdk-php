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
 * AddDevice请求参数结构体
 *
 * @method string getDeviceName() 获取<p>新建设备的名称</p>
 * @method void setDeviceName(string $DeviceName) 设置<p>新建设备的名称</p>
 * @method string getRemark() 获取<p>新建设备的备注</p>
 * @method void setRemark(string $Remark) 设置<p>新建设备的备注</p>
 * @method string getDataKey() 获取<p>新建设备的base64密钥字符串，非必选，如果不填写则由系统自动生成</p>
 * @method void setDataKey(string $DataKey) 设置<p>新建设备的base64密钥字符串，非必选，如果不填写则由系统自动生成</p>
 * @method boolean getEncrypted() 获取<p>是否设置预置密钥。<br>true：设置预置密钥；<br>false：不设置预置密钥。</p>
 * @method void setEncrypted(boolean $Encrypted) 设置<p>是否设置预置密钥。<br>true：设置预置密钥；<br>false：不设置预置密钥。</p>
 * @method integer getAccessScope() 获取<p>接入环境。0：公有云网关；1：自有网关；2：公有云网关和自有网关。不填默认公有云网关。<br>具体含义：<br>公有云网关：即该设备只能接入公有云网关（就近接入）<br>自有网关：即该设备只能接入已经注册上线的自有网关（就近接入或固定ip接入）<br>公有云网关和自有网关：即该设备同时可以接入公有云网关和已经注册上线的自有网关（就近接入或固定ip接入）</p>
 * @method void setAccessScope(integer $AccessScope) 设置<p>接入环境。0：公有云网关；1：自有网关；2：公有云网关和自有网关。不填默认公有云网关。<br>具体含义：<br>公有云网关：即该设备只能接入公有云网关（就近接入）<br>自有网关：即该设备只能接入已经注册上线的自有网关（就近接入或固定ip接入）<br>公有云网关和自有网关：即该设备同时可以接入公有云网关和已经注册上线的自有网关（就近接入或固定ip接入）</p>
 * @method integer getLicensePayMode() 获取<p>license付费方式：<br>0，月度授权<br>1，永久授权<br>若不传则默认为月度授权，永久授权设备需要调用OrderPerLicense接口支付授权费，否则设备无法使用</p>
 * @method void setLicensePayMode(integer $LicensePayMode) 设置<p>license付费方式：<br>0，月度授权<br>1，永久授权<br>若不传则默认为月度授权，永久授权设备需要调用OrderPerLicense接口支付授权费，否则设备无法使用</p>
 * @method string getGroupName() 获取<p>设备分组名称，非必选，预留参数，需要分组时传入GroupId</p>
 * @method void setGroupName(string $GroupName) 设置<p>设备分组名称，非必选，预留参数，需要分组时传入GroupId</p>
 * @method string getGroupId() 获取<p>设备分组ID，非必选，如果不填写则默认设备无分组</p>
 * @method void setGroupId(string $GroupId) 设置<p>设备分组ID，非必选，如果不填写则默认设备无分组</p>
 * @method integer getFlowTrunc() 获取<p>设备无流量包处理方式，0: 按量付费，1: 截断加速</p>
 * @method void setFlowTrunc(integer $FlowTrunc) 设置<p>设备无流量包处理方式，0: 按量付费，1: 截断加速</p>
 */
class AddDeviceRequest extends AbstractModel
{
    /**
     * @var string <p>新建设备的名称</p>
     */
    public $DeviceName;

    /**
     * @var string <p>新建设备的备注</p>
     */
    public $Remark;

    /**
     * @var string <p>新建设备的base64密钥字符串，非必选，如果不填写则由系统自动生成</p>
     */
    public $DataKey;

    /**
     * @var boolean <p>是否设置预置密钥。<br>true：设置预置密钥；<br>false：不设置预置密钥。</p>
     */
    public $Encrypted;

    /**
     * @var integer <p>接入环境。0：公有云网关；1：自有网关；2：公有云网关和自有网关。不填默认公有云网关。<br>具体含义：<br>公有云网关：即该设备只能接入公有云网关（就近接入）<br>自有网关：即该设备只能接入已经注册上线的自有网关（就近接入或固定ip接入）<br>公有云网关和自有网关：即该设备同时可以接入公有云网关和已经注册上线的自有网关（就近接入或固定ip接入）</p>
     */
    public $AccessScope;

    /**
     * @var integer <p>license付费方式：<br>0，月度授权<br>1，永久授权<br>若不传则默认为月度授权，永久授权设备需要调用OrderPerLicense接口支付授权费，否则设备无法使用</p>
     */
    public $LicensePayMode;

    /**
     * @var string <p>设备分组名称，非必选，预留参数，需要分组时传入GroupId</p>
     */
    public $GroupName;

    /**
     * @var string <p>设备分组ID，非必选，如果不填写则默认设备无分组</p>
     */
    public $GroupId;

    /**
     * @var integer <p>设备无流量包处理方式，0: 按量付费，1: 截断加速</p>
     */
    public $FlowTrunc;

    /**
     * @param string $DeviceName <p>新建设备的名称</p>
     * @param string $Remark <p>新建设备的备注</p>
     * @param string $DataKey <p>新建设备的base64密钥字符串，非必选，如果不填写则由系统自动生成</p>
     * @param boolean $Encrypted <p>是否设置预置密钥。<br>true：设置预置密钥；<br>false：不设置预置密钥。</p>
     * @param integer $AccessScope <p>接入环境。0：公有云网关；1：自有网关；2：公有云网关和自有网关。不填默认公有云网关。<br>具体含义：<br>公有云网关：即该设备只能接入公有云网关（就近接入）<br>自有网关：即该设备只能接入已经注册上线的自有网关（就近接入或固定ip接入）<br>公有云网关和自有网关：即该设备同时可以接入公有云网关和已经注册上线的自有网关（就近接入或固定ip接入）</p>
     * @param integer $LicensePayMode <p>license付费方式：<br>0，月度授权<br>1，永久授权<br>若不传则默认为月度授权，永久授权设备需要调用OrderPerLicense接口支付授权费，否则设备无法使用</p>
     * @param string $GroupName <p>设备分组名称，非必选，预留参数，需要分组时传入GroupId</p>
     * @param string $GroupId <p>设备分组ID，非必选，如果不填写则默认设备无分组</p>
     * @param integer $FlowTrunc <p>设备无流量包处理方式，0: 按量付费，1: 截断加速</p>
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
        if (array_key_exists("DeviceName",$param) and $param["DeviceName"] !== null) {
            $this->DeviceName = $param["DeviceName"];
        }

        if (array_key_exists("Remark",$param) and $param["Remark"] !== null) {
            $this->Remark = $param["Remark"];
        }

        if (array_key_exists("DataKey",$param) and $param["DataKey"] !== null) {
            $this->DataKey = $param["DataKey"];
        }

        if (array_key_exists("Encrypted",$param) and $param["Encrypted"] !== null) {
            $this->Encrypted = $param["Encrypted"];
        }

        if (array_key_exists("AccessScope",$param) and $param["AccessScope"] !== null) {
            $this->AccessScope = $param["AccessScope"];
        }

        if (array_key_exists("LicensePayMode",$param) and $param["LicensePayMode"] !== null) {
            $this->LicensePayMode = $param["LicensePayMode"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("FlowTrunc",$param) and $param["FlowTrunc"] !== null) {
            $this->FlowTrunc = $param["FlowTrunc"];
        }
    }
}
