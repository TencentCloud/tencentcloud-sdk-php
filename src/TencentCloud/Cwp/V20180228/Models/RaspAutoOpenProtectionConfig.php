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
namespace TencentCloud\Cwp\V20180228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 新增资产自动开启应用防护时使用的防护配置
 *
 * @method integer getVulDefEnable() 获取<p>应用攻击防护 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method void setVulDefEnable(integer $VulDefEnable) 设置<p>应用攻击防护 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method integer getVulDefMode() 获取<p>检测模式 0:标准 1:重保</p><p>枚举值：</p><ul><li>0： 标准</li><li>1： 重保</li></ul>
 * @method void setVulDefMode(integer $VulDefMode) 设置<p>检测模式 0:标准 1:重保</p><p>枚举值：</p><ul><li>0： 标准</li><li>1： 重保</li></ul>
 * @method integer getVulDefAction() 获取<p>拦截动作 0:仅告警 1:全量拦截 2:仅拦截标准模式告警</p><p>枚举值：</p><ul><li>0： 仅告警</li><li>1： 全量拦截</li><li>2： 仅拦截标准模式告警</li></ul>
 * @method void setVulDefAction(integer $VulDefAction) 设置<p>拦截动作 0:仅告警 1:全量拦截 2:仅拦截标准模式告警</p><p>枚举值：</p><ul><li>0： 仅告警</li><li>1： 全量拦截</li><li>2： 仅拦截标准模式告警</li></ul>
 * @method integer getMemShellDefEnable() 获取<p>内存马扫描 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method void setMemShellDefEnable(integer $MemShellDefEnable) 设置<p>内存马扫描 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
 * @method integer getSafeInject() 获取<p>更多防护 0:不注入会重启的进程 1:注入</p><p>枚举值：</p><ul><li>0： 不注入会重启的进程</li><li>1： 注入</li></ul>
 * @method void setSafeInject(integer $SafeInject) 设置<p>更多防护 0:不注入会重启的进程 1:注入</p><p>枚举值：</p><ul><li>0： 不注入会重启的进程</li><li>1： 注入</li></ul>
 * @method integer getPerformanceLimitCpu() 获取<p>CPU阈值百分比 可配区间50-95</p><p>取值范围：[50, 95]</p><p>默认值：90</p>
 * @method void setPerformanceLimitCpu(integer $PerformanceLimitCpu) 设置<p>CPU阈值百分比 可配区间50-95</p><p>取值范围：[50, 95]</p><p>默认值：90</p>
 * @method integer getPerformanceLimitMem() 获取<p>内存阈值百分比 可配区间50-95</p><p>取值范围：[50, 95]</p><p>默认值：90</p>
 * @method void setPerformanceLimitMem(integer $PerformanceLimitMem) 设置<p>内存阈值百分比 可配区间50-95</p><p>取值范围：[50, 95]</p><p>默认值：90</p>
 * @method integer getPerformanceLimitMemAmount() 获取<p>剩余内存阈值，单位MB，取值100-1024</p><p>取值范围：[100, 1024]</p><p>单位：MB</p><p>默认值：500</p>
 * @method void setPerformanceLimitMemAmount(integer $PerformanceLimitMemAmount) 设置<p>剩余内存阈值，单位MB，取值100-1024</p><p>取值范围：[100, 1024]</p><p>单位：MB</p><p>默认值：500</p>
 */
class RaspAutoOpenProtectionConfig extends AbstractModel
{
    /**
     * @var integer <p>应用攻击防护 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     */
    public $VulDefEnable;

    /**
     * @var integer <p>检测模式 0:标准 1:重保</p><p>枚举值：</p><ul><li>0： 标准</li><li>1： 重保</li></ul>
     */
    public $VulDefMode;

    /**
     * @var integer <p>拦截动作 0:仅告警 1:全量拦截 2:仅拦截标准模式告警</p><p>枚举值：</p><ul><li>0： 仅告警</li><li>1： 全量拦截</li><li>2： 仅拦截标准模式告警</li></ul>
     */
    public $VulDefAction;

    /**
     * @var integer <p>内存马扫描 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     */
    public $MemShellDefEnable;

    /**
     * @var integer <p>更多防护 0:不注入会重启的进程 1:注入</p><p>枚举值：</p><ul><li>0： 不注入会重启的进程</li><li>1： 注入</li></ul>
     */
    public $SafeInject;

    /**
     * @var integer <p>CPU阈值百分比 可配区间50-95</p><p>取值范围：[50, 95]</p><p>默认值：90</p>
     */
    public $PerformanceLimitCpu;

    /**
     * @var integer <p>内存阈值百分比 可配区间50-95</p><p>取值范围：[50, 95]</p><p>默认值：90</p>
     */
    public $PerformanceLimitMem;

    /**
     * @var integer <p>剩余内存阈值，单位MB，取值100-1024</p><p>取值范围：[100, 1024]</p><p>单位：MB</p><p>默认值：500</p>
     */
    public $PerformanceLimitMemAmount;

    /**
     * @param integer $VulDefEnable <p>应用攻击防护 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     * @param integer $VulDefMode <p>检测模式 0:标准 1:重保</p><p>枚举值：</p><ul><li>0： 标准</li><li>1： 重保</li></ul>
     * @param integer $VulDefAction <p>拦截动作 0:仅告警 1:全量拦截 2:仅拦截标准模式告警</p><p>枚举值：</p><ul><li>0： 仅告警</li><li>1： 全量拦截</li><li>2： 仅拦截标准模式告警</li></ul>
     * @param integer $MemShellDefEnable <p>内存马扫描 0:关闭 1:开启</p><p>枚举值：</p><ul><li>0： 关闭</li><li>1： 开启</li></ul>
     * @param integer $SafeInject <p>更多防护 0:不注入会重启的进程 1:注入</p><p>枚举值：</p><ul><li>0： 不注入会重启的进程</li><li>1： 注入</li></ul>
     * @param integer $PerformanceLimitCpu <p>CPU阈值百分比 可配区间50-95</p><p>取值范围：[50, 95]</p><p>默认值：90</p>
     * @param integer $PerformanceLimitMem <p>内存阈值百分比 可配区间50-95</p><p>取值范围：[50, 95]</p><p>默认值：90</p>
     * @param integer $PerformanceLimitMemAmount <p>剩余内存阈值，单位MB，取值100-1024</p><p>取值范围：[100, 1024]</p><p>单位：MB</p><p>默认值：500</p>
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
        if (array_key_exists("VulDefEnable",$param) and $param["VulDefEnable"] !== null) {
            $this->VulDefEnable = $param["VulDefEnable"];
        }

        if (array_key_exists("VulDefMode",$param) and $param["VulDefMode"] !== null) {
            $this->VulDefMode = $param["VulDefMode"];
        }

        if (array_key_exists("VulDefAction",$param) and $param["VulDefAction"] !== null) {
            $this->VulDefAction = $param["VulDefAction"];
        }

        if (array_key_exists("MemShellDefEnable",$param) and $param["MemShellDefEnable"] !== null) {
            $this->MemShellDefEnable = $param["MemShellDefEnable"];
        }

        if (array_key_exists("SafeInject",$param) and $param["SafeInject"] !== null) {
            $this->SafeInject = $param["SafeInject"];
        }

        if (array_key_exists("PerformanceLimitCpu",$param) and $param["PerformanceLimitCpu"] !== null) {
            $this->PerformanceLimitCpu = $param["PerformanceLimitCpu"];
        }

        if (array_key_exists("PerformanceLimitMem",$param) and $param["PerformanceLimitMem"] !== null) {
            $this->PerformanceLimitMem = $param["PerformanceLimitMem"];
        }

        if (array_key_exists("PerformanceLimitMemAmount",$param) and $param["PerformanceLimitMemAmount"] !== null) {
            $this->PerformanceLimitMemAmount = $param["PerformanceLimitMemAmount"];
        }
    }
}
