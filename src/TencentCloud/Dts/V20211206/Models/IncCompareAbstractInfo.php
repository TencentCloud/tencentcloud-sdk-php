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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 增量校验阶段的摘要信息
 *
 * @method string getStartPosition() 获取<p>增量起始位点</p>
 * @method void setStartPosition(string $StartPosition) 设置<p>增量起始位点</p>
 * @method string getCurrentPosition() 获取<p>增量当前位点</p>
 * @method void setCurrentPosition(string $CurrentPosition) 设置<p>增量当前位点</p>
 * @method integer getCheckedRecord() 获取<p>已校验行数</p>
 * @method void setCheckedRecord(integer $CheckedRecord) 设置<p>已校验行数</p>
 * @method integer getDiffRecord() 获取<p>不一致行数</p>
 * @method void setDiffRecord(integer $DiffRecord) 设置<p>不一致行数</p>
 * @method integer getDiffTable() 获取<p>不一致表的数量</p>
 * @method void setDiffTable(integer $DiffTable) 设置<p>不一致表的数量</p>
 * @method integer getStartPositionTime() 获取<p>时间范围增量校验起始时间，Unix 秒级时间戳</p><p>单位：秒</p>
 * @method void setStartPositionTime(integer $StartPositionTime) 设置<p>时间范围增量校验起始时间，Unix 秒级时间戳</p><p>单位：秒</p>
 * @method integer getCurrentPositionTime() 获取<p>时间范围增量校验当前进度时间，Unix 秒级时间戳</p><p>单位：秒</p>
 * @method void setCurrentPositionTime(integer $CurrentPositionTime) 设置<p>时间范围增量校验当前进度时间，Unix 秒级时间戳</p><p>单位：秒</p>
 * @method integer getUnavailableRecord() 获取<p>跳过校验记录数：无主键表等场景未校验的记录数</p>
 * @method void setUnavailableRecord(integer $UnavailableRecord) 设置<p>跳过校验记录数：无主键表等场景未校验的记录数</p>
 */
class IncCompareAbstractInfo extends AbstractModel
{
    /**
     * @var string <p>增量起始位点</p>
     */
    public $StartPosition;

    /**
     * @var string <p>增量当前位点</p>
     */
    public $CurrentPosition;

    /**
     * @var integer <p>已校验行数</p>
     */
    public $CheckedRecord;

    /**
     * @var integer <p>不一致行数</p>
     */
    public $DiffRecord;

    /**
     * @var integer <p>不一致表的数量</p>
     */
    public $DiffTable;

    /**
     * @var integer <p>时间范围增量校验起始时间，Unix 秒级时间戳</p><p>单位：秒</p>
     */
    public $StartPositionTime;

    /**
     * @var integer <p>时间范围增量校验当前进度时间，Unix 秒级时间戳</p><p>单位：秒</p>
     */
    public $CurrentPositionTime;

    /**
     * @var integer <p>跳过校验记录数：无主键表等场景未校验的记录数</p>
     */
    public $UnavailableRecord;

    /**
     * @param string $StartPosition <p>增量起始位点</p>
     * @param string $CurrentPosition <p>增量当前位点</p>
     * @param integer $CheckedRecord <p>已校验行数</p>
     * @param integer $DiffRecord <p>不一致行数</p>
     * @param integer $DiffTable <p>不一致表的数量</p>
     * @param integer $StartPositionTime <p>时间范围增量校验起始时间，Unix 秒级时间戳</p><p>单位：秒</p>
     * @param integer $CurrentPositionTime <p>时间范围增量校验当前进度时间，Unix 秒级时间戳</p><p>单位：秒</p>
     * @param integer $UnavailableRecord <p>跳过校验记录数：无主键表等场景未校验的记录数</p>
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
        if (array_key_exists("StartPosition",$param) and $param["StartPosition"] !== null) {
            $this->StartPosition = $param["StartPosition"];
        }

        if (array_key_exists("CurrentPosition",$param) and $param["CurrentPosition"] !== null) {
            $this->CurrentPosition = $param["CurrentPosition"];
        }

        if (array_key_exists("CheckedRecord",$param) and $param["CheckedRecord"] !== null) {
            $this->CheckedRecord = $param["CheckedRecord"];
        }

        if (array_key_exists("DiffRecord",$param) and $param["DiffRecord"] !== null) {
            $this->DiffRecord = $param["DiffRecord"];
        }

        if (array_key_exists("DiffTable",$param) and $param["DiffTable"] !== null) {
            $this->DiffTable = $param["DiffTable"];
        }

        if (array_key_exists("StartPositionTime",$param) and $param["StartPositionTime"] !== null) {
            $this->StartPositionTime = $param["StartPositionTime"];
        }

        if (array_key_exists("CurrentPositionTime",$param) and $param["CurrentPositionTime"] !== null) {
            $this->CurrentPositionTime = $param["CurrentPositionTime"];
        }

        if (array_key_exists("UnavailableRecord",$param) and $param["UnavailableRecord"] !== null) {
            $this->UnavailableRecord = $param["UnavailableRecord"];
        }
    }
}
