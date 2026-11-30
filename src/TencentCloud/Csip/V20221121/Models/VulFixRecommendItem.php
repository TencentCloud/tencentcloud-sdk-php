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
 * 可合并修复的漏洞项
 *
 * @method integer getVulId() 获取漏洞ID
 * @method void setVulId(integer $VulId) 设置漏洞ID
 * @method string getVulName() 获取漏洞名称
 * @method void setVulName(string $VulName) 设置漏洞名称
 * @method string getCveId() 获取CVE编号
 * @method void setCveId(string $CveId) 设置CVE编号
 * @method boolean getIsCurrent() 获取是否为当前待修复的漏洞。
true 时前端展示「当前漏洞」标签，且该行不可取消勾选
 * @method void setIsCurrent(boolean $IsCurrent) 设置是否为当前待修复的漏洞。
true 时前端展示「当前漏洞」标签，且该行不可取消勾选
 * @method integer getAffectedHostCount() 获取影响主机数，已与请求参数 InstanceIds 取交集
 * @method void setAffectedHostCount(integer $AffectedHostCount) 设置影响主机数，已与请求参数 InstanceIds 取交集
 * @method integer getAffectedComponentCount() 获取影响组件数，已限制在当前漏洞的组件范围内
 * @method void setAffectedComponentCount(integer $AffectedComponentCount) 设置影响组件数，已限制在当前漏洞的组件范围内
 * @method array getInstanceIds() 获取影响主机实例ID列表，已与请求参数 InstanceIds 取交集，调用 CreateVulFixTask 时可直接作为该漏洞的修复资产范围
 * @method void setInstanceIds(array $InstanceIds) 设置影响主机实例ID列表，已与请求参数 InstanceIds 取交集，调用 CreateVulFixTask 时可直接作为该漏洞的修复资产范围
 * @method array getComponents() 获取影响组件名称列表，已限制在当前漏洞的组件范围内
 * @method void setComponents(array $Components) 设置影响组件名称列表，已限制在当前漏洞的组件范围内
 * @method boolean getNeedReboot() 获取修复后是否需要重启系统
 * @method void setNeedReboot(boolean $NeedReboot) 设置修复后是否需要重启系统
 */
class VulFixRecommendItem extends AbstractModel
{
    /**
     * @var integer 漏洞ID
     */
    public $VulId;

    /**
     * @var string 漏洞名称
     */
    public $VulName;

    /**
     * @var string CVE编号
     */
    public $CveId;

    /**
     * @var boolean 是否为当前待修复的漏洞。
true 时前端展示「当前漏洞」标签，且该行不可取消勾选
     */
    public $IsCurrent;

    /**
     * @var integer 影响主机数，已与请求参数 InstanceIds 取交集
     */
    public $AffectedHostCount;

    /**
     * @var integer 影响组件数，已限制在当前漏洞的组件范围内
     */
    public $AffectedComponentCount;

    /**
     * @var array 影响主机实例ID列表，已与请求参数 InstanceIds 取交集，调用 CreateVulFixTask 时可直接作为该漏洞的修复资产范围
     */
    public $InstanceIds;

    /**
     * @var array 影响组件名称列表，已限制在当前漏洞的组件范围内
     */
    public $Components;

    /**
     * @var boolean 修复后是否需要重启系统
     */
    public $NeedReboot;

    /**
     * @param integer $VulId 漏洞ID
     * @param string $VulName 漏洞名称
     * @param string $CveId CVE编号
     * @param boolean $IsCurrent 是否为当前待修复的漏洞。
true 时前端展示「当前漏洞」标签，且该行不可取消勾选
     * @param integer $AffectedHostCount 影响主机数，已与请求参数 InstanceIds 取交集
     * @param integer $AffectedComponentCount 影响组件数，已限制在当前漏洞的组件范围内
     * @param array $InstanceIds 影响主机实例ID列表，已与请求参数 InstanceIds 取交集，调用 CreateVulFixTask 时可直接作为该漏洞的修复资产范围
     * @param array $Components 影响组件名称列表，已限制在当前漏洞的组件范围内
     * @param boolean $NeedReboot 修复后是否需要重启系统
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
        if (array_key_exists("VulId",$param) and $param["VulId"] !== null) {
            $this->VulId = $param["VulId"];
        }

        if (array_key_exists("VulName",$param) and $param["VulName"] !== null) {
            $this->VulName = $param["VulName"];
        }

        if (array_key_exists("CveId",$param) and $param["CveId"] !== null) {
            $this->CveId = $param["CveId"];
        }

        if (array_key_exists("IsCurrent",$param) and $param["IsCurrent"] !== null) {
            $this->IsCurrent = $param["IsCurrent"];
        }

        if (array_key_exists("AffectedHostCount",$param) and $param["AffectedHostCount"] !== null) {
            $this->AffectedHostCount = $param["AffectedHostCount"];
        }

        if (array_key_exists("AffectedComponentCount",$param) and $param["AffectedComponentCount"] !== null) {
            $this->AffectedComponentCount = $param["AffectedComponentCount"];
        }

        if (array_key_exists("InstanceIds",$param) and $param["InstanceIds"] !== null) {
            $this->InstanceIds = $param["InstanceIds"];
        }

        if (array_key_exists("Components",$param) and $param["Components"] !== null) {
            $this->Components = $param["Components"];
        }

        if (array_key_exists("NeedReboot",$param) and $param["NeedReboot"] !== null) {
            $this->NeedReboot = $param["NeedReboot"];
        }
    }
}
