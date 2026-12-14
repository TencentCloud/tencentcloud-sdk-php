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
 * 技能扫描统计（租户维度）
 *
 * @method integer getAlertCount() 获取<p>技能扫描未处理告警数</p>
 * @method void setAlertCount(integer $AlertCount) 设置<p>技能扫描未处理告警数</p>
 * @method integer getAlertNewCount() 获取<p>今日新增告警数，按告警首次产生时间统计</p>
 * @method void setAlertNewCount(integer $AlertNewCount) 设置<p>今日新增告警数，按告警首次产生时间统计</p>
 * @method integer getAssetCount() 获取<p>AI Agent 主机总数</p>
 * @method void setAssetCount(integer $AssetCount) 设置<p>AI Agent 主机总数</p>
 */
class SkillScanStat extends AbstractModel
{
    /**
     * @var integer <p>技能扫描未处理告警数</p>
     */
    public $AlertCount;

    /**
     * @var integer <p>今日新增告警数，按告警首次产生时间统计</p>
     */
    public $AlertNewCount;

    /**
     * @var integer <p>AI Agent 主机总数</p>
     */
    public $AssetCount;

    /**
     * @param integer $AlertCount <p>技能扫描未处理告警数</p>
     * @param integer $AlertNewCount <p>今日新增告警数，按告警首次产生时间统计</p>
     * @param integer $AssetCount <p>AI Agent 主机总数</p>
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
        if (array_key_exists("AlertCount",$param) and $param["AlertCount"] !== null) {
            $this->AlertCount = $param["AlertCount"];
        }

        if (array_key_exists("AlertNewCount",$param) and $param["AlertNewCount"] !== null) {
            $this->AlertNewCount = $param["AlertNewCount"];
        }

        if (array_key_exists("AssetCount",$param) and $param["AssetCount"] !== null) {
            $this->AssetCount = $param["AssetCount"];
        }
    }
}
