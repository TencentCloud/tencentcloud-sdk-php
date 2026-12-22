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
 * ModifyAgentSecurityConfig请求参数结构体
 *
 * @method array getMemberId() 获取<p>集团账号的成员id</p>
 * @method void setMemberId(array $MemberId) 设置<p>集团账号的成员id</p>
 * @method integer getEnhanceLogMode() 获取<p>增强日志模式：0 关闭，1 开启；省略不修改</p>
 * @method void setEnhanceLogMode(integer $EnhanceLogMode) 设置<p>增强日志模式：0 关闭，1 开启；省略不修改</p>
 * @method integer getMalwarePocMode() 获取<p>自适应威胁检测：0 关闭，1 开启；省略不修改</p>
 * @method void setMalwarePocMode(integer $MalwarePocMode) 设置<p>自适应威胁检测：0 关闭，1 开启；省略不修改</p>
 * @method array getLogCollectSettings() 获取<p>日志采集类型：tcp_src_port、tcp_ingress、http_egress、http_ingress、app_access。省略不修改；全不选传 [&quot;none&quot;] 或显式空数组；none 不能混传。</p>
 * @method void setLogCollectSettings(array $LogCollectSettings) 设置<p>日志采集类型：tcp_src_port、tcp_ingress、http_egress、http_ingress、app_access。省略不修改；全不选传 [&quot;none&quot;] 或显式空数组；none 不能混传。</p>
 * @method string getAssetSelectionType() 获取<p>资产选择方式：all、tag 或 direct；省略不修改范围，更新范围时必传</p>
 * @method void setAssetSelectionType(string $AssetSelectionType) 设置<p>资产选择方式：all、tag 或 direct；省略不修改范围，更新范围时必传</p>
 * @method array getTagIds() 获取<p>tag 模式选中的标签 ID</p>
 * @method void setTagIds(array $TagIds) 设置<p>tag 模式选中的标签 ID</p>
 * @method array getInstanceIDs() 获取<p>direct 模式直选的主机实例 ID</p>
 * @method void setInstanceIDs(array $InstanceIDs) 设置<p>direct 模式直选的主机实例 ID</p>
 * @method array getExcludeInstanceIDs() 获取<p>all 模式排除的主机实例 ID</p>
 * @method void setExcludeInstanceIDs(array $ExcludeInstanceIDs) 设置<p>all 模式排除的主机实例 ID</p>
 */
class ModifyAgentSecurityConfigRequest extends AbstractModel
{
    /**
     * @var array <p>集团账号的成员id</p>
     */
    public $MemberId;

    /**
     * @var integer <p>增强日志模式：0 关闭，1 开启；省略不修改</p>
     */
    public $EnhanceLogMode;

    /**
     * @var integer <p>自适应威胁检测：0 关闭，1 开启；省略不修改</p>
     */
    public $MalwarePocMode;

    /**
     * @var array <p>日志采集类型：tcp_src_port、tcp_ingress、http_egress、http_ingress、app_access。省略不修改；全不选传 [&quot;none&quot;] 或显式空数组；none 不能混传。</p>
     */
    public $LogCollectSettings;

    /**
     * @var string <p>资产选择方式：all、tag 或 direct；省略不修改范围，更新范围时必传</p>
     */
    public $AssetSelectionType;

    /**
     * @var array <p>tag 模式选中的标签 ID</p>
     */
    public $TagIds;

    /**
     * @var array <p>direct 模式直选的主机实例 ID</p>
     */
    public $InstanceIDs;

    /**
     * @var array <p>all 模式排除的主机实例 ID</p>
     */
    public $ExcludeInstanceIDs;

    /**
     * @param array $MemberId <p>集团账号的成员id</p>
     * @param integer $EnhanceLogMode <p>增强日志模式：0 关闭，1 开启；省略不修改</p>
     * @param integer $MalwarePocMode <p>自适应威胁检测：0 关闭，1 开启；省略不修改</p>
     * @param array $LogCollectSettings <p>日志采集类型：tcp_src_port、tcp_ingress、http_egress、http_ingress、app_access。省略不修改；全不选传 [&quot;none&quot;] 或显式空数组；none 不能混传。</p>
     * @param string $AssetSelectionType <p>资产选择方式：all、tag 或 direct；省略不修改范围，更新范围时必传</p>
     * @param array $TagIds <p>tag 模式选中的标签 ID</p>
     * @param array $InstanceIDs <p>direct 模式直选的主机实例 ID</p>
     * @param array $ExcludeInstanceIDs <p>all 模式排除的主机实例 ID</p>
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
        if (array_key_exists("MemberId",$param) and $param["MemberId"] !== null) {
            $this->MemberId = $param["MemberId"];
        }

        if (array_key_exists("EnhanceLogMode",$param) and $param["EnhanceLogMode"] !== null) {
            $this->EnhanceLogMode = $param["EnhanceLogMode"];
        }

        if (array_key_exists("MalwarePocMode",$param) and $param["MalwarePocMode"] !== null) {
            $this->MalwarePocMode = $param["MalwarePocMode"];
        }

        if (array_key_exists("LogCollectSettings",$param) and $param["LogCollectSettings"] !== null) {
            $this->LogCollectSettings = $param["LogCollectSettings"];
        }

        if (array_key_exists("AssetSelectionType",$param) and $param["AssetSelectionType"] !== null) {
            $this->AssetSelectionType = $param["AssetSelectionType"];
        }

        if (array_key_exists("TagIds",$param) and $param["TagIds"] !== null) {
            $this->TagIds = $param["TagIds"];
        }

        if (array_key_exists("InstanceIDs",$param) and $param["InstanceIDs"] !== null) {
            $this->InstanceIDs = $param["InstanceIDs"];
        }

        if (array_key_exists("ExcludeInstanceIDs",$param) and $param["ExcludeInstanceIDs"] !== null) {
            $this->ExcludeInstanceIDs = $param["ExcludeInstanceIDs"];
        }
    }
}
