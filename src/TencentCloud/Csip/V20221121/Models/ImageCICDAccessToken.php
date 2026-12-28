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
 * 容器镜像cicd访问token
 *
 * @method integer getId() 获取<p>CI/CD Token Id</p>
 * @method void setId(integer $Id) 设置<p>CI/CD Token Id</p>
 * @method string getName() 获取<p>CI/CD名称</p>
 * @method void setName(string $Name) 设置<p>CI/CD名称</p>
 * @method string getToken() 获取<p>脱敏后的CI/CD Token</p>
 * @method void setToken(string $Token) 设置<p>脱敏后的CI/CD Token</p>
 * @method integer getPeriod() 获取<p>扫描结果存储时长</p><p>单位：天</p>
 * @method void setPeriod(integer $Period) 设置<p>扫描结果存储时长</p><p>单位：天</p>
 * @method integer getImageCnt() 获取<p>已扫描镜像数</p>
 * @method void setImageCnt(integer $ImageCnt) 设置<p>已扫描镜像数</p>
 * @method integer getIaCFileCnt() 获取<p>已扫描文件数</p>
 * @method void setIaCFileCnt(integer $IaCFileCnt) 设置<p>已扫描文件数</p>
 * @method string getOwnerAccountName() 获取<p>所属账号名</p>
 * @method void setOwnerAccountName(string $OwnerAccountName) 设置<p>所属账号名</p>
 * @method string getOwnerUin() 获取<p>所属账号uin</p>
 * @method void setOwnerUin(string $OwnerUin) 设置<p>所属账号uin</p>
 * @method integer getOwnerAppId() 获取<p>所属账号appid</p>
 * @method void setOwnerAppId(integer $OwnerAppId) 设置<p>所属账号appid</p>
 * @method string getLastScanStatus() 获取<p>最近扫描状态</p><p>枚举值：</p><ul><li>NOT_SCANNED： 未扫描</li><li>SCANNING： 扫描中</li><li>SCAN_EXCEPTION： 扫描异常</li><li>FINISHED： 已扫描</li></ul>
 * @method void setLastScanStatus(string $LastScanStatus) 设置<p>最近扫描状态</p><p>枚举值：</p><ul><li>NOT_SCANNED： 未扫描</li><li>SCANNING： 扫描中</li><li>SCAN_EXCEPTION： 扫描异常</li><li>FINISHED： 已扫描</li></ul>
 * @method string getLastCICDScanStatus() 获取<p>CICD最后扫描状态</p>
 * @method void setLastCICDScanStatus(string $LastCICDScanStatus) 设置<p>CICD最后扫描状态</p>
 * @method string getLastCICDScanTime() 获取<p>CICD最后扫描时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setLastCICDScanTime(string $LastCICDScanTime) 设置<p>CICD最后扫描时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method string getCICDScanFailReason() 获取<p>CICD最后扫描失败原因</p>
 * @method void setCICDScanFailReason(string $CICDScanFailReason) 设置<p>CICD最后扫描失败原因</p>
 * @method string getCICDScanSolution() 获取<p>CICD最后扫描失败解决方案</p>
 * @method void setCICDScanSolution(string $CICDScanSolution) 设置<p>CICD最后扫描失败解决方案</p>
 * @method string getLastIaCScanStatus() 获取<p>IaC最后扫描状态</p>
 * @method void setLastIaCScanStatus(string $LastIaCScanStatus) 设置<p>IaC最后扫描状态</p>
 * @method string getLastIaCScanTime() 获取<p>IaC最后扫描时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method void setLastIaCScanTime(string $LastIaCScanTime) 设置<p>IaC最后扫描时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
 * @method string getIaCScanFailReason() 获取<p>IaC最后扫描失败原因</p>
 * @method void setIaCScanFailReason(string $IaCScanFailReason) 设置<p>IaC最后扫描失败原因</p>
 * @method string getIaCScanSolution() 获取<p>IaC最后扫描失败解决方案</p>
 * @method void setIaCScanSolution(string $IaCScanSolution) 设置<p>IaC最后扫描失败解决方案</p>
 */
class ImageCICDAccessToken extends AbstractModel
{
    /**
     * @var integer <p>CI/CD Token Id</p>
     */
    public $Id;

    /**
     * @var string <p>CI/CD名称</p>
     */
    public $Name;

    /**
     * @var string <p>脱敏后的CI/CD Token</p>
     */
    public $Token;

    /**
     * @var integer <p>扫描结果存储时长</p><p>单位：天</p>
     */
    public $Period;

    /**
     * @var integer <p>已扫描镜像数</p>
     */
    public $ImageCnt;

    /**
     * @var integer <p>已扫描文件数</p>
     */
    public $IaCFileCnt;

    /**
     * @var string <p>所属账号名</p>
     */
    public $OwnerAccountName;

    /**
     * @var string <p>所属账号uin</p>
     */
    public $OwnerUin;

    /**
     * @var integer <p>所属账号appid</p>
     */
    public $OwnerAppId;

    /**
     * @var string <p>最近扫描状态</p><p>枚举值：</p><ul><li>NOT_SCANNED： 未扫描</li><li>SCANNING： 扫描中</li><li>SCAN_EXCEPTION： 扫描异常</li><li>FINISHED： 已扫描</li></ul>
     */
    public $LastScanStatus;

    /**
     * @var string <p>CICD最后扫描状态</p>
     */
    public $LastCICDScanStatus;

    /**
     * @var string <p>CICD最后扫描时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $LastCICDScanTime;

    /**
     * @var string <p>CICD最后扫描失败原因</p>
     */
    public $CICDScanFailReason;

    /**
     * @var string <p>CICD最后扫描失败解决方案</p>
     */
    public $CICDScanSolution;

    /**
     * @var string <p>IaC最后扫描状态</p>
     */
    public $LastIaCScanStatus;

    /**
     * @var string <p>IaC最后扫描时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     */
    public $LastIaCScanTime;

    /**
     * @var string <p>IaC最后扫描失败原因</p>
     */
    public $IaCScanFailReason;

    /**
     * @var string <p>IaC最后扫描失败解决方案</p>
     */
    public $IaCScanSolution;

    /**
     * @param integer $Id <p>CI/CD Token Id</p>
     * @param string $Name <p>CI/CD名称</p>
     * @param string $Token <p>脱敏后的CI/CD Token</p>
     * @param integer $Period <p>扫描结果存储时长</p><p>单位：天</p>
     * @param integer $ImageCnt <p>已扫描镜像数</p>
     * @param integer $IaCFileCnt <p>已扫描文件数</p>
     * @param string $OwnerAccountName <p>所属账号名</p>
     * @param string $OwnerUin <p>所属账号uin</p>
     * @param integer $OwnerAppId <p>所属账号appid</p>
     * @param string $LastScanStatus <p>最近扫描状态</p><p>枚举值：</p><ul><li>NOT_SCANNED： 未扫描</li><li>SCANNING： 扫描中</li><li>SCAN_EXCEPTION： 扫描异常</li><li>FINISHED： 已扫描</li></ul>
     * @param string $LastCICDScanStatus <p>CICD最后扫描状态</p>
     * @param string $LastCICDScanTime <p>CICD最后扫描时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param string $CICDScanFailReason <p>CICD最后扫描失败原因</p>
     * @param string $CICDScanSolution <p>CICD最后扫描失败解决方案</p>
     * @param string $LastIaCScanStatus <p>IaC最后扫描状态</p>
     * @param string $LastIaCScanTime <p>IaC最后扫描时间</p><p>参数格式：YYYY-MM-DD hh:mm:ss</p>
     * @param string $IaCScanFailReason <p>IaC最后扫描失败原因</p>
     * @param string $IaCScanSolution <p>IaC最后扫描失败解决方案</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Token",$param) and $param["Token"] !== null) {
            $this->Token = $param["Token"];
        }

        if (array_key_exists("Period",$param) and $param["Period"] !== null) {
            $this->Period = $param["Period"];
        }

        if (array_key_exists("ImageCnt",$param) and $param["ImageCnt"] !== null) {
            $this->ImageCnt = $param["ImageCnt"];
        }

        if (array_key_exists("IaCFileCnt",$param) and $param["IaCFileCnt"] !== null) {
            $this->IaCFileCnt = $param["IaCFileCnt"];
        }

        if (array_key_exists("OwnerAccountName",$param) and $param["OwnerAccountName"] !== null) {
            $this->OwnerAccountName = $param["OwnerAccountName"];
        }

        if (array_key_exists("OwnerUin",$param) and $param["OwnerUin"] !== null) {
            $this->OwnerUin = $param["OwnerUin"];
        }

        if (array_key_exists("OwnerAppId",$param) and $param["OwnerAppId"] !== null) {
            $this->OwnerAppId = $param["OwnerAppId"];
        }

        if (array_key_exists("LastScanStatus",$param) and $param["LastScanStatus"] !== null) {
            $this->LastScanStatus = $param["LastScanStatus"];
        }

        if (array_key_exists("LastCICDScanStatus",$param) and $param["LastCICDScanStatus"] !== null) {
            $this->LastCICDScanStatus = $param["LastCICDScanStatus"];
        }

        if (array_key_exists("LastCICDScanTime",$param) and $param["LastCICDScanTime"] !== null) {
            $this->LastCICDScanTime = $param["LastCICDScanTime"];
        }

        if (array_key_exists("CICDScanFailReason",$param) and $param["CICDScanFailReason"] !== null) {
            $this->CICDScanFailReason = $param["CICDScanFailReason"];
        }

        if (array_key_exists("CICDScanSolution",$param) and $param["CICDScanSolution"] !== null) {
            $this->CICDScanSolution = $param["CICDScanSolution"];
        }

        if (array_key_exists("LastIaCScanStatus",$param) and $param["LastIaCScanStatus"] !== null) {
            $this->LastIaCScanStatus = $param["LastIaCScanStatus"];
        }

        if (array_key_exists("LastIaCScanTime",$param) and $param["LastIaCScanTime"] !== null) {
            $this->LastIaCScanTime = $param["LastIaCScanTime"];
        }

        if (array_key_exists("IaCScanFailReason",$param) and $param["IaCScanFailReason"] !== null) {
            $this->IaCScanFailReason = $param["IaCScanFailReason"];
        }

        if (array_key_exists("IaCScanSolution",$param) and $param["IaCScanSolution"] !== null) {
            $this->IaCScanSolution = $param["IaCScanSolution"];
        }
    }
}
