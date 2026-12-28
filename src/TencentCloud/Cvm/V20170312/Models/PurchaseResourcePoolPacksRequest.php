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
namespace TencentCloud\Cvm\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * PurchaseResourcePoolPacks请求参数结构体
 *
 * @method string getZone() 获取<p>实例资源池预扣包所在可用区。形如：ap-guangzhou-6。可通过<a href="https://cloud.tencent.com/document/product/213/15707">DescribeZones</a>接口获取可用区列表。</p>
 * @method void setZone(string $Zone) 设置<p>实例资源池预扣包所在可用区。形如：ap-guangzhou-6。可通过<a href="https://cloud.tencent.com/document/product/213/15707">DescribeZones</a>接口获取可用区列表。</p>
 * @method string getInstanceType() 获取<p>实例资源池预扣包的规格，仅支持半整机/整机规格。形如：SA9.96XLARGE1152（SA9半整机）。</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>实例资源池预扣包的规格，仅支持半整机/整机规格。形如：SA9.96XLARGE1152（SA9半整机）。</p>
 * @method integer getInstanceCount() 获取<p>实例资源池预扣包的数量。1个数量代表1个半整机/整机资源池。取值范围：1-100。</p>
 * @method void setInstanceCount(integer $InstanceCount) 设置<p>实例资源池预扣包的数量。1个数量代表1个半整机/整机资源池。取值范围：1-100。</p>
 * @method integer getPeriod() 获取<p>实例资源池预扣包的时长，单位：月。取值范围：1-60。</p>
 * @method void setPeriod(integer $Period) 设置<p>实例资源池预扣包的时长，单位：月。取值范围：1-60。</p>
 * @method string getResourcePoolPackType() 获取<p>实例资源池类型。取值范围：</p><li>EXCLUSIVE：独享（默认值）</li><li>SHARED：共享</li>注意：第一期仅支持EXCLUSIVE类型。
 * @method void setResourcePoolPackType(string $ResourcePoolPackType) 设置<p>实例资源池类型。取值范围：</p><li>EXCLUSIVE：独享（默认值）</li><li>SHARED：共享</li>注意：第一期仅支持EXCLUSIVE类型。
 * @method boolean getAutoPlacement() 获取<p>自动放置开关，默认开启（true）。</p><li>开启：在不指定实例资源池创建实例时，系统会在开启了该能力的实例资源池里寻找合适的池子创建实例。</li><li>关闭：在不指定实例资源池创建实例时，系统不会在该池子里创建实例，只有在指定实例资源池创建实例时，指定了该池子的ID，才允许在池子内创建实例。</li>
 * @method void setAutoPlacement(boolean $AutoPlacement) 设置<p>自动放置开关，默认开启（true）。</p><li>开启：在不指定实例资源池创建实例时，系统会在开启了该能力的实例资源池里寻找合适的池子创建实例。</li><li>关闭：在不指定实例资源池创建实例时，系统不会在该池子里创建实例，只有在指定实例资源池创建实例时，指定了该池子的ID，才允许在池子内创建实例。</li>
 * @method string getDedicatedResourcePoolPackName() 获取<p>实例资源池的名称。长度限制：1-60个字符，支持中文、英文、数字、连接线&quot;-&quot;、下划线&quot;_&quot;。</p>
 * @method void setDedicatedResourcePoolPackName(string $DedicatedResourcePoolPackName) 设置<p>实例资源池的名称。长度限制：1-60个字符，支持中文、英文、数字、连接线&quot;-&quot;、下划线&quot;_&quot;。</p>
 * @method string getRenewFlag() 获取<p>自动续费标识。取值范围：</p><li>NOTIFY_AND_AUTO_RENEW：通知过期且自动续费</li><li>NOTIFY_AND_MANUAL_RENEW：通知过期不自动续费（默认值）</li><li>DISABLE_NOTIFY_AND_MANUAL_RENEW：不通知过期不自动续费</li>
 * @method void setRenewFlag(string $RenewFlag) 设置<p>自动续费标识。取值范围：</p><li>NOTIFY_AND_AUTO_RENEW：通知过期且自动续费</li><li>NOTIFY_AND_MANUAL_RENEW：通知过期不自动续费（默认值）</li><li>DISABLE_NOTIFY_AND_MANUAL_RENEW：不通知过期不自动续费</li>
 * @method boolean getDryRun() 获取<p>试运行，用于校验请求参数是否正确。默认为false。</p><li>true：发送检查请求，不会创建实例资源池。检查项包括是否填写了必需参数，请求格式，业务限制等。如果检查不通过，则返回对应错误码；如果检查通过，则返回RequestId。</li><li>false（默认值）：发送正常请求，通过检查后直接创建实例资源池。</li>
 * @method void setDryRun(boolean $DryRun) 设置<p>试运行，用于校验请求参数是否正确。默认为false。</p><li>true：发送检查请求，不会创建实例资源池。检查项包括是否填写了必需参数，请求格式，业务限制等。如果检查不通过，则返回对应错误码；如果检查通过，则返回RequestId。</li><li>false（默认值）：发送正常请求，通过检查后直接创建实例资源池。</li>
 */
class PurchaseResourcePoolPacksRequest extends AbstractModel
{
    /**
     * @var string <p>实例资源池预扣包所在可用区。形如：ap-guangzhou-6。可通过<a href="https://cloud.tencent.com/document/product/213/15707">DescribeZones</a>接口获取可用区列表。</p>
     */
    public $Zone;

    /**
     * @var string <p>实例资源池预扣包的规格，仅支持半整机/整机规格。形如：SA9.96XLARGE1152（SA9半整机）。</p>
     */
    public $InstanceType;

    /**
     * @var integer <p>实例资源池预扣包的数量。1个数量代表1个半整机/整机资源池。取值范围：1-100。</p>
     */
    public $InstanceCount;

    /**
     * @var integer <p>实例资源池预扣包的时长，单位：月。取值范围：1-60。</p>
     */
    public $Period;

    /**
     * @var string <p>实例资源池类型。取值范围：</p><li>EXCLUSIVE：独享（默认值）</li><li>SHARED：共享</li>注意：第一期仅支持EXCLUSIVE类型。
     */
    public $ResourcePoolPackType;

    /**
     * @var boolean <p>自动放置开关，默认开启（true）。</p><li>开启：在不指定实例资源池创建实例时，系统会在开启了该能力的实例资源池里寻找合适的池子创建实例。</li><li>关闭：在不指定实例资源池创建实例时，系统不会在该池子里创建实例，只有在指定实例资源池创建实例时，指定了该池子的ID，才允许在池子内创建实例。</li>
     */
    public $AutoPlacement;

    /**
     * @var string <p>实例资源池的名称。长度限制：1-60个字符，支持中文、英文、数字、连接线&quot;-&quot;、下划线&quot;_&quot;。</p>
     */
    public $DedicatedResourcePoolPackName;

    /**
     * @var string <p>自动续费标识。取值范围：</p><li>NOTIFY_AND_AUTO_RENEW：通知过期且自动续费</li><li>NOTIFY_AND_MANUAL_RENEW：通知过期不自动续费（默认值）</li><li>DISABLE_NOTIFY_AND_MANUAL_RENEW：不通知过期不自动续费</li>
     */
    public $RenewFlag;

    /**
     * @var boolean <p>试运行，用于校验请求参数是否正确。默认为false。</p><li>true：发送检查请求，不会创建实例资源池。检查项包括是否填写了必需参数，请求格式，业务限制等。如果检查不通过，则返回对应错误码；如果检查通过，则返回RequestId。</li><li>false（默认值）：发送正常请求，通过检查后直接创建实例资源池。</li>
     */
    public $DryRun;

    /**
     * @param string $Zone <p>实例资源池预扣包所在可用区。形如：ap-guangzhou-6。可通过<a href="https://cloud.tencent.com/document/product/213/15707">DescribeZones</a>接口获取可用区列表。</p>
     * @param string $InstanceType <p>实例资源池预扣包的规格，仅支持半整机/整机规格。形如：SA9.96XLARGE1152（SA9半整机）。</p>
     * @param integer $InstanceCount <p>实例资源池预扣包的数量。1个数量代表1个半整机/整机资源池。取值范围：1-100。</p>
     * @param integer $Period <p>实例资源池预扣包的时长，单位：月。取值范围：1-60。</p>
     * @param string $ResourcePoolPackType <p>实例资源池类型。取值范围：</p><li>EXCLUSIVE：独享（默认值）</li><li>SHARED：共享</li>注意：第一期仅支持EXCLUSIVE类型。
     * @param boolean $AutoPlacement <p>自动放置开关，默认开启（true）。</p><li>开启：在不指定实例资源池创建实例时，系统会在开启了该能力的实例资源池里寻找合适的池子创建实例。</li><li>关闭：在不指定实例资源池创建实例时，系统不会在该池子里创建实例，只有在指定实例资源池创建实例时，指定了该池子的ID，才允许在池子内创建实例。</li>
     * @param string $DedicatedResourcePoolPackName <p>实例资源池的名称。长度限制：1-60个字符，支持中文、英文、数字、连接线&quot;-&quot;、下划线&quot;_&quot;。</p>
     * @param string $RenewFlag <p>自动续费标识。取值范围：</p><li>NOTIFY_AND_AUTO_RENEW：通知过期且自动续费</li><li>NOTIFY_AND_MANUAL_RENEW：通知过期不自动续费（默认值）</li><li>DISABLE_NOTIFY_AND_MANUAL_RENEW：不通知过期不自动续费</li>
     * @param boolean $DryRun <p>试运行，用于校验请求参数是否正确。默认为false。</p><li>true：发送检查请求，不会创建实例资源池。检查项包括是否填写了必需参数，请求格式，业务限制等。如果检查不通过，则返回对应错误码；如果检查通过，则返回RequestId。</li><li>false（默认值）：发送正常请求，通过检查后直接创建实例资源池。</li>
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
        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceCount",$param) and $param["InstanceCount"] !== null) {
            $this->InstanceCount = $param["InstanceCount"];
        }

        if (array_key_exists("Period",$param) and $param["Period"] !== null) {
            $this->Period = $param["Period"];
        }

        if (array_key_exists("ResourcePoolPackType",$param) and $param["ResourcePoolPackType"] !== null) {
            $this->ResourcePoolPackType = $param["ResourcePoolPackType"];
        }

        if (array_key_exists("AutoPlacement",$param) and $param["AutoPlacement"] !== null) {
            $this->AutoPlacement = $param["AutoPlacement"];
        }

        if (array_key_exists("DedicatedResourcePoolPackName",$param) and $param["DedicatedResourcePoolPackName"] !== null) {
            $this->DedicatedResourcePoolPackName = $param["DedicatedResourcePoolPackName"];
        }

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }

        if (array_key_exists("DryRun",$param) and $param["DryRun"] !== null) {
            $this->DryRun = $param["DryRun"];
        }
    }
}
